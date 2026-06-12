<?php

class ReportEngine
{
    private mysqli $conn;
    private string $databaseName;
    private ?array $schemaCache = null;
    private ?array $reportsCache = null;
    private array $numericTypes = ['tinyint', 'smallint', 'mediumint', 'int', 'bigint', 'decimal', 'float', 'double', 'real'];
    private array $dateTypes = ['date', 'datetime', 'timestamp', 'time', 'year'];
    private array $textTypes = ['tinytext', 'text', 'mediumtext', 'longtext'];

    public function __construct(mysqli $conn, ?string $databaseName = null)
    {
        $this->conn = $conn;
        $this->databaseName = $databaseName ?: DB_NAME;
    }

    public function analyzeDatabase(): array
    {
        $schema = $this->getSchema();
        $reports = $this->getAvailableReports();
        $relationshipCount = 0;

        foreach ($schema as $tableMeta) {
            $relationshipCount += count($tableMeta['relationships']);
        }

        return [
            'tables' => $schema,
            'reports' => $reports,
            'stats' => [
                'table_count' => count($schema),
                'report_count' => count($reports),
                'relationship_count' => $relationshipCount,
                'tables_with_data' => count(array_filter($schema, static fn(array $tableMeta): bool => ($tableMeta['row_count'] ?? 0) > 0)),
            ],
        ];
    }

    public function getAvailableReports(): array
    {
        if ($this->reportsCache !== null) {
            return $this->reportsCache;
        }

        $reports = [];
        foreach ($this->getSchema() as $table => $meta) {
            if (($meta['row_count'] ?? 0) <= 0) {
                continue;
            }

            $baseLabel = $meta['entity_label'];
            $dateField = $meta['preferred_date_field'];
            $numericField = $meta['preferred_numeric_field'];
            $groupField = $meta['preferred_group_field'];

            $reports[] = [
                'id' => $this->buildReportId($table, 'detail'),
                'kind' => 'detail',
                'table' => $table,
                'title' => 'Detailed ' . $baseLabel . ' Report',
                'description' => 'Full table preview with detected totals, relationships, and optional date filters.',
                'date_field' => $dateField,
                'numeric_field' => $numericField,
                'group_field' => null,
                'purpose' => $meta['purpose'],
            ];

            if ($dateField !== null) {
                $reports[] = [
                    'id' => $this->buildReportId($table, 'timeline', $dateField, $numericField),
                    'kind' => 'timeline',
                    'table' => $table,
                    'title' => $numericField !== null ? 'Timeline Summary of ' . $baseLabel : 'Activity Timeline of ' . $baseLabel,
                    'description' => 'Automatically grouped by the detected date field ' . $this->humanize($dateField) . '.',
                    'date_field' => $dateField,
                    'numeric_field' => $numericField,
                    'group_field' => null,
                    'purpose' => $meta['purpose'],
                ];
            }

            if ($groupField !== null) {
                $reports[] = [
                    'id' => $this->buildReportId($table, 'group', $groupField, $numericField),
                    'kind' => 'group',
                    'table' => $table,
                    'title' => 'Grouped ' . $baseLabel . ' Analysis',
                    'description' => 'Records grouped by the detected field ' . $this->humanize($groupField) . '.',
                    'date_field' => $dateField,
                    'numeric_field' => $numericField,
                    'group_field' => $groupField,
                    'purpose' => $meta['purpose'],
                ];
            }
        }

        usort($reports, static fn(array $a, array $b): int => strcmp($a['title'], $b['title']));
        return $this->reportsCache = $reports;
    }

    public function getReportDefinition(string $reportId): ?array
    {
        foreach ($this->getAvailableReports() as $report) {
            if ($report['id'] === $reportId) {
                return $report;
            }
        }

        return null;
    }

    public function executeReport(string $reportId, array $filters = []): ?array
    {
        $definition = $this->getReportDefinition($reportId);
        if ($definition === null) {
            return null;
        }

        $tableMeta = $this->getSchema()[$definition['table']] ?? null;
        if ($tableMeta === null) {
            return null;
        }

        $filters = $this->normalizeFilters($filters, $definition);

        return match ($definition['kind']) {
            'detail' => $this->runDetailReport($definition, $tableMeta, $filters),
            'timeline' => $this->runTimelineReport($definition, $tableMeta, $filters),
            'group' => $this->runGroupReport($definition, $tableMeta, $filters),
            default => null,
        };
    }

    private function getSchema(): array
    {
        if ($this->schemaCache !== null) {
            return $this->schemaCache;
        }

        $schema = [];
        $databaseName = $this->conn->real_escape_string($this->databaseName);
        $tablesResult = $this->conn->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = '{$databaseName}' AND TABLE_TYPE = 'BASE TABLE' ORDER BY TABLE_NAME");

        while ($tableRow = $tablesResult->fetch_assoc()) {
            $table = $tableRow['TABLE_NAME'];
            $columns = [];
            $columnMap = [];
            $primaryKey = null;

            $columnsResult = $this->conn->query(
                "SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, COLUMN_KEY, IS_NULLABLE
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = '{$databaseName}' AND TABLE_NAME = '" . $this->conn->real_escape_string($table) . "'
                 ORDER BY ORDINAL_POSITION"
            );

            while ($column = $columnsResult->fetch_assoc()) {
                $column['is_numeric'] = in_array(strtolower($column['DATA_TYPE']), $this->numericTypes, true);
                $column['is_date'] = in_array(strtolower($column['DATA_TYPE']), $this->dateTypes, true);
                $column['is_text'] = in_array(strtolower($column['DATA_TYPE']), $this->textTypes, true);
                $columns[] = $column;
                $columnMap[$column['COLUMN_NAME']] = $column;

                if ($column['COLUMN_KEY'] === 'PRI' && $primaryKey === null) {
                    $primaryKey = $column['COLUMN_NAME'];
                }
            }

            $relationships = [];
            $relationshipsResult = $this->conn->query(
                "SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                 FROM information_schema.KEY_COLUMN_USAGE
                 WHERE TABLE_SCHEMA = '{$databaseName}'
                   AND TABLE_NAME = '" . $this->conn->real_escape_string($table) . "'
                   AND REFERENCED_TABLE_NAME IS NOT NULL"
            );

            while ($relationship = $relationshipsResult->fetch_assoc()) {
                $relationships[$relationship['COLUMN_NAME']] = [
                    'column' => $relationship['COLUMN_NAME'],
                    'referenced_table' => $relationship['REFERENCED_TABLE_NAME'],
                    'referenced_column' => $relationship['REFERENCED_COLUMN_NAME'],
                    'source' => 'foreign_key',
                ];
            }

            $schema[$table] = [
                'table' => $table,
                'columns' => $columns,
                'column_map' => $columnMap,
                'primary_key' => $primaryKey,
                'row_count' => $this->getTableRowCount($table),
                'relationships' => $relationships,
                'purpose' => $this->detectPurpose($table, $columns),
                'label_column' => $this->detectLabelColumn($columns),
                'entity_label' => $this->buildEntityLabel($table),
            ];
        }

        foreach ($schema as $table => &$tableMeta) {
            foreach ($tableMeta['columns'] as $column) {
                $columnName = $column['COLUMN_NAME'];
                if (isset($tableMeta['relationships'][$columnName])) {
                    continue;
                }

                $guessedTable = $this->guessRelationshipTable($columnName, array_keys($schema));
                if ($guessedTable !== null) {
                    $tableMeta['relationships'][$columnName] = [
                        'column' => $columnName,
                        'referenced_table' => $guessedTable,
                        'referenced_column' => $schema[$guessedTable]['primary_key'] ?? 'id',
                        'source' => 'name_guess',
                    ];
                }
            }

            $tableMeta['preferred_date_field'] = $this->pickPreferredDateField($tableMeta['columns']);
            $tableMeta['preferred_numeric_field'] = $this->pickPreferredNumericField($tableMeta['columns']);
            $tableMeta['preferred_group_field'] = $this->pickPreferredGroupField($tableMeta);
        }
        unset($tableMeta);

        return $this->schemaCache = $schema;
    }

    private function getTableRowCount(string $table): int
    {
        $result = $this->conn->query('SELECT COUNT(*) AS total FROM ' . $this->quoteIdentifier($table));
        return $result ? (int) ($result->fetch_assoc()['total'] ?? 0) : 0;
    }

    private function runDetailReport(array $definition, array $tableMeta, array $filters): array
    {
        $alias = 'base';
        $selectParts = [];
        $joinParts = [];
        $columns = [];
        $joinedAliases = [];

        foreach ($tableMeta['columns'] as $columnMeta) {
            $column = $columnMeta['COLUMN_NAME'];
            $selectParts[] = $alias . '.' . $this->quoteIdentifier($column) . ' AS ' . $this->quoteIdentifier($column);
            $columns[] = ['key' => $column, 'label' => $this->humanize($column)];
        }

        foreach ($tableMeta['relationships'] as $column => $relationship) {
            $relatedMeta = $this->getSchema()[$relationship['referenced_table']] ?? null;
            $labelColumn = $relatedMeta['label_column'] ?? null;

            if ($relatedMeta === null || $labelColumn === null) {
                continue;
            }

            $joinAlias = 'rel_' . count($joinedAliases);
            $joinedAliases[] = $joinAlias;
            $joinParts[] = 'LEFT JOIN ' . $this->quoteIdentifier($relationship['referenced_table']) . ' ' . $joinAlias
                . ' ON ' . $alias . '.' . $this->quoteIdentifier($column)
                . ' = ' . $joinAlias . '.' . $this->quoteIdentifier($relationship['referenced_column']);

            $labelAlias = $column . '_label';
            $selectParts[] = $joinAlias . '.' . $this->quoteIdentifier($labelColumn) . ' AS ' . $this->quoteIdentifier($labelAlias);
            $columns[] = ['key' => $labelAlias, 'label' => $this->humanize($column) . ' Label'];
        }

        $whereParts = [];
        $params = [];
        $types = '';
        if ($definition['date_field'] !== null) {
            $this->appendDateFilters($whereParts, $params, $types, $alias, $definition['date_field'], $filters);
        }

        $query = 'SELECT ' . implode(', ', $selectParts)
            . ' FROM ' . $this->quoteIdentifier($definition['table']) . ' ' . $alias . ' '
            . implode(' ', $joinParts)
            . $this->buildWhereClause($whereParts)
            . $this->buildOrderClause($definition['date_field'], $tableMeta['primary_key'], $alias)
            . ' LIMIT 250';

        $rows = $this->fetchAll($query, $types, $params);

        return [
            'definition' => $definition,
            'table_meta' => $tableMeta,
            'filters' => $filters,
            'columns' => $columns,
            'rows' => $rows,
            'summary' => $this->buildDetailSummary($definition['table'], $tableMeta, $filters, $rows),
            'analysis_notes' => [
                'Detected purpose: ' . ucfirst($tableMeta['purpose']) . '.',
                'Detected date field: ' . ($definition['date_field'] ? $this->humanize($definition['date_field']) : 'not available') . '.',
                'Detected numeric field for totals: ' . ($definition['numeric_field'] ? $this->humanize($definition['numeric_field']) : 'not available') . '.',
            ],
        ];
    }

    private function runTimelineReport(array $definition, array $tableMeta, array $filters): array
    {
        $alias = 'base';
        $dateField = $definition['date_field'];
        $metricField = $definition['numeric_field'];
        $whereParts = [];
        $params = [];
        $types = '';
        $this->appendDateFilters($whereParts, $params, $types, $alias, $dateField, $filters);

        $selectParts = ['DATE(' . $alias . '.' . $this->quoteIdentifier($dateField) . ') AS period', 'COUNT(*) AS record_count'];
        if ($metricField !== null) {
            $selectParts[] = 'SUM(COALESCE(' . $alias . '.' . $this->quoteIdentifier($metricField) . ', 0)) AS total_value';
            $selectParts[] = 'AVG(COALESCE(' . $alias . '.' . $this->quoteIdentifier($metricField) . ', 0)) AS average_value';
        }

        $query = 'SELECT ' . implode(', ', $selectParts)
            . ' FROM ' . $this->quoteIdentifier($definition['table']) . ' ' . $alias
            . $this->buildWhereClause($whereParts)
            . ' GROUP BY DATE(' . $alias . '.' . $this->quoteIdentifier($dateField) . ') ORDER BY period DESC LIMIT 180';

        $rows = $this->fetchAll($query, $types, $params);

        return [
            'definition' => $definition,
            'table_meta' => $tableMeta,
            'filters' => $filters,
            'columns' => !empty($rows)
                ? $this->buildColumnsFromRows($rows)
                : [
                    ['key' => 'period', 'label' => 'Period'],
                    ['key' => 'record_count', 'label' => 'Record Count'],
                    ['key' => 'total_value', 'label' => 'Total Value'],
                    ['key' => 'average_value', 'label' => 'Average Value'],
                ],
            'rows' => $rows,
            'summary' => $this->buildAggregateSummary($definition['table'], $tableMeta, $filters, $metricField, $dateField),
            'analysis_notes' => [
                'Records were grouped automatically by ' . $this->humanize($dateField) . '.',
                $metricField !== null ? 'The value field ' . $this->humanize($metricField) . ' was used for totals and averages.' : 'No numeric amount field was detected, so the timeline uses record counts only.',
            ],
        ];
    }

    private function runGroupReport(array $definition, array $tableMeta, array $filters): array
    {
        $alias = 'base';
        $groupField = $definition['group_field'];
        $metricField = $definition['numeric_field'];
        $dateField = $definition['date_field'];
        $displayExpression = $alias . '.' . $this->quoteIdentifier($groupField);
        $joinPart = '';

        if (isset($tableMeta['relationships'][$groupField])) {
            $relationship = $tableMeta['relationships'][$groupField];
            $relatedMeta = $this->getSchema()[$relationship['referenced_table']] ?? null;
            if ($relatedMeta !== null && $relatedMeta['label_column'] !== null) {
                $joinAlias = 'grp_rel';
                $displayExpression = 'COALESCE(' . $joinAlias . '.' . $this->quoteIdentifier($relatedMeta['label_column']) . ', ' . $alias . '.' . $this->quoteIdentifier($groupField) . ')';
                $joinPart = ' LEFT JOIN ' . $this->quoteIdentifier($relationship['referenced_table']) . ' ' . $joinAlias
                    . ' ON ' . $alias . '.' . $this->quoteIdentifier($groupField) . ' = ' . $joinAlias . '.' . $this->quoteIdentifier($relationship['referenced_column']);
            }
        }

        $whereParts = [];
        $params = [];
        $types = '';
        if ($dateField !== null) {
            $this->appendDateFilters($whereParts, $params, $types, $alias, $dateField, $filters);
        }

        $selectParts = [$displayExpression . ' AS group_label', 'COUNT(*) AS record_count'];
        if ($metricField !== null) {
            $selectParts[] = 'SUM(COALESCE(' . $alias . '.' . $this->quoteIdentifier($metricField) . ', 0)) AS total_value';
        }

        $query = 'SELECT ' . implode(', ', $selectParts)
            . ' FROM ' . $this->quoteIdentifier($definition['table']) . ' ' . $alias
            . $joinPart
            . $this->buildWhereClause($whereParts)
            . ' GROUP BY group_label ORDER BY ' . ($metricField !== null ? 'total_value' : 'record_count') . ' DESC, group_label ASC';

        $rows = $this->fetchAll($query, $types, $params);

        return [
            'definition' => $definition,
            'table_meta' => $tableMeta,
            'filters' => $filters,
            'columns' => !empty($rows)
                ? $this->buildColumnsFromRows($rows)
                : [
                    ['key' => 'group_label', 'label' => 'Group Label'],
                    ['key' => 'record_count', 'label' => 'Record Count'],
                    ['key' => 'total_value', 'label' => 'Total Value'],
                ],
            'rows' => $rows,
            'summary' => $this->buildAggregateSummary($definition['table'], $tableMeta, $filters, $metricField, $dateField),
            'analysis_notes' => [
                'Records were grouped automatically by ' . $this->humanize($groupField) . '.',
                'Grouping logic is inferred from schema analysis and relationship detection.',
            ],
        ];
    }

    private function buildDetailSummary(string $table, array $tableMeta, array $filters, array $rows): array
    {
        $summary = [
            ['label' => 'Displayed Rows', 'value' => count($rows)],
            ['label' => 'Table Rows', 'value' => $tableMeta['row_count']],
        ];

        $numericColumns = array_filter($tableMeta['columns'], fn(array $column): bool => $column['is_numeric'] && !$this->looksLikeIdentifier($column['COLUMN_NAME']));
        $numericColumns = array_slice(array_values($numericColumns), 0, 4);

        if (empty($numericColumns)) {
            return $summary;
        }

        $whereParts = [];
        $params = [];
        $types = '';
        $alias = 'base';

        if (!empty($filters['start_date']) || !empty($filters['end_date'])) {
            $dateField = $this->pickPreferredDateField($tableMeta['columns']);
            if ($dateField !== null) {
                $this->appendDateFilters($whereParts, $params, $types, $alias, $dateField, $filters);
            }
        }

        $aggregateParts = [];
        foreach ($numericColumns as $column) {
            $aggregateParts[] = 'SUM(COALESCE(' . $alias . '.' . $this->quoteIdentifier($column['COLUMN_NAME']) . ', 0)) AS ' . $this->quoteIdentifier('sum_' . $column['COLUMN_NAME']);
        }

        $result = $this->fetchSingle(
            'SELECT ' . implode(', ', $aggregateParts) . ' FROM ' . $this->quoteIdentifier($table) . ' ' . $alias . $this->buildWhereClause($whereParts),
            $types,
            $params
        );

        foreach ($numericColumns as $column) {
            $summary[] = ['label' => 'Total ' . $this->humanize($column['COLUMN_NAME']), 'value' => $result['sum_' . $column['COLUMN_NAME']] ?? 0];
        }

        return $summary;
    }

    private function buildAggregateSummary(string $table, array $tableMeta, array $filters, ?string $metricField, ?string $dateField): array
    {
        $alias = 'base';
        $whereParts = [];
        $params = [];
        $types = '';

        if ($dateField !== null) {
            $this->appendDateFilters($whereParts, $params, $types, $alias, $dateField, $filters);
        }

        $selectParts = ['COUNT(*) AS record_count'];
        if ($metricField !== null) {
            $selectParts[] = 'SUM(COALESCE(' . $alias . '.' . $this->quoteIdentifier($metricField) . ', 0)) AS total_value';
            $selectParts[] = 'AVG(COALESCE(' . $alias . '.' . $this->quoteIdentifier($metricField) . ', 0)) AS average_value';
        }

        $result = $this->fetchSingle(
            'SELECT ' . implode(', ', $selectParts) . ' FROM ' . $this->quoteIdentifier($table) . ' ' . $alias . $this->buildWhereClause($whereParts),
            $types,
            $params
        );

        $summary = [['label' => 'Record Count', 'value' => $result['record_count'] ?? 0]];
        if ($metricField !== null) {
            $summary[] = ['label' => 'Total ' . $this->humanize($metricField), 'value' => $result['total_value'] ?? 0];
            $summary[] = ['label' => 'Average ' . $this->humanize($metricField), 'value' => round((float) ($result['average_value'] ?? 0), 2)];
        }

        if ($dateField !== null && (!empty($filters['start_date']) || !empty($filters['end_date']))) {
            $summary[] = ['label' => 'Date Filter', 'value' => trim(($filters['start_date'] ?: '...') . ' to ' . ($filters['end_date'] ?: '...'))];
        }

        return $summary;
    }

    private function fetchAll(string $query, string $types = '', array $params = []): array
    {
        $stmt = $this->prepareAndBind($query, $types, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        $stmt->close();
        return $rows;
    }

    private function fetchSingle(string $query, string $types = '', array $params = []): array
    {
        $stmt = $this->prepareAndBind($query, $types, $params);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc() ?: [];
        $stmt->close();
        return $row;
    }

    private function prepareAndBind(string $query, string $types, array $params): mysqli_stmt
    {
        $stmt = $this->conn->prepare($query);
        if (!$stmt) {
            throw new RuntimeException('Failed to prepare report query: ' . $this->conn->error);
        }

        if ($types !== '' && !empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        return $stmt;
    }

    private function appendDateFilters(array &$whereParts, array &$params, string &$types, string $alias, string $dateField, array $filters): void
    {
        if (!empty($filters['start_date'])) {
            $whereParts[] = 'DATE(' . $alias . '.' . $this->quoteIdentifier($dateField) . ') >= ?';
            $params[] = $filters['start_date'];
            $types .= 's';
        }

        if (!empty($filters['end_date'])) {
            $whereParts[] = 'DATE(' . $alias . '.' . $this->quoteIdentifier($dateField) . ') <= ?';
            $params[] = $filters['end_date'];
            $types .= 's';
        }
    }

    private function buildWhereClause(array $whereParts): string
    {
        return empty($whereParts) ? '' : ' WHERE ' . implode(' AND ', $whereParts);
    }

    private function buildOrderClause(?string $dateField, ?string $primaryKey, string $alias): string
    {
        if ($dateField !== null) {
            return ' ORDER BY ' . $alias . '.' . $this->quoteIdentifier($dateField) . ' DESC';
        }

        if ($primaryKey !== null) {
            return ' ORDER BY ' . $alias . '.' . $this->quoteIdentifier($primaryKey) . ' DESC';
        }

        return '';
    }

    private function normalizeFilters(array $filters, array $definition): array
    {
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';

        if ($definition['date_field'] === null) {
            $startDate = '';
            $endDate = '';
        }

        return [
            'start_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ? $startDate : '',
            'end_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ? $endDate : '',
        ];
    }

    private function detectPurpose(string $table, array $columns): string
    {
        $haystack = strtolower($table . ' ' . implode(' ', array_map(static fn(array $column): string => $column['COLUMN_NAME'], $columns)));
        $map = [
            'financial' => ['invoice', 'payment', 'expense', 'amount', 'cost', 'price', 'balance', 'transaction'],
            'customer' => ['customer', 'client', 'buyer'],
            'supplier' => ['supplier', 'vendor'],
            'inventory' => ['fabric', 'stock', 'inventory', 'item', 'quantity', 'warehouse'],
            'production' => ['production', 'line', 'machine', 'order', 'finished'],
            'user activity' => ['user', 'employee', 'staff', 'role'],
            'returns' => ['return', 'refund'],
        ];

        foreach ($map as $purpose => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($haystack, $keyword)) {
                    return $purpose;
                }
            }
        }

        return 'operational';
    }

    private function detectLabelColumn(array $columns): ?string
    {
        foreach (['name', 'title', 'code', 'email', 'phone', 'description'] as $candidate) {
            foreach ($columns as $column) {
                if (strcasecmp($column['COLUMN_NAME'], $candidate) === 0) {
                    return $column['COLUMN_NAME'];
                }
            }
        }

        foreach ($columns as $column) {
            if (!$column['is_numeric'] && !$column['is_date'] && !$column['is_text']) {
                return $column['COLUMN_NAME'];
            }
        }

        return null;
    }

    private function pickPreferredDateField(array $columns): ?string
    {
        foreach (['date', 'created', 'updated', 'start', 'end', 'time'] as $keyword) {
            foreach ($columns as $column) {
                if ($column['is_date'] && str_contains(strtolower($column['COLUMN_NAME']), $keyword)) {
                    return $column['COLUMN_NAME'];
                }
            }
        }

        foreach ($columns as $column) {
            if ($column['is_date']) {
                return $column['COLUMN_NAME'];
            }
        }

        return null;
    }

    private function pickPreferredNumericField(array $columns): ?string
    {
        foreach (['amount', 'total', 'cost', 'price', 'value', 'balance', 'quantity', 'qty'] as $keyword) {
            foreach ($columns as $column) {
                if ($column['is_numeric'] && !$this->looksLikeIdentifier($column['COLUMN_NAME']) && str_contains(strtolower($column['COLUMN_NAME']), $keyword)) {
                    return $column['COLUMN_NAME'];
                }
            }
        }

        foreach ($columns as $column) {
            if ($column['is_numeric'] && !$this->looksLikeIdentifier($column['COLUMN_NAME'])) {
                return $column['COLUMN_NAME'];
            }
        }

        return null;
    }

    private function pickPreferredGroupField(array $tableMeta): ?string
    {
        foreach ($tableMeta['relationships'] as $column => $relationship) {
            if ($column !== $tableMeta['primary_key']) {
                return $column;
            }
        }

        foreach (['status', 'type', 'category', 'line', 'user', 'supplier', 'customer'] as $keyword) {
            foreach ($tableMeta['columns'] as $column) {
                if ($column['is_numeric'] || $column['is_text'] || $column['is_date']) {
                    continue;
                }

                if (str_contains(strtolower($column['COLUMN_NAME']), $keyword)) {
                    return $column['COLUMN_NAME'];
                }
            }
        }

        foreach ($tableMeta['columns'] as $column) {
            if (!$column['is_numeric'] && !$column['is_text'] && !$column['is_date'] && $column['COLUMN_NAME'] !== $tableMeta['primary_key']) {
                return $column['COLUMN_NAME'];
            }
        }

        return null;
    }

    private function guessRelationshipTable(string $columnName, array $knownTables): ?string
    {
        if (!str_ends_with(strtolower($columnName), '_id')) {
            return null;
        }

        $baseName = strtolower(substr($columnName, 0, -3));
        $candidates = [$baseName, $baseName . 's', $baseName . 'es', preg_replace('/y$/', 'ies', $baseName)];

        foreach ($knownTables as $table) {
            if (in_array(strtolower($table), $candidates, true)) {
                return $table;
            }
        }

        return null;
    }

    private function buildEntityLabel(string $table): string
    {
        $label = $this->humanize($table);
        return str_ends_with(strtolower($label), 's') ? rtrim($label, 's') : $label;
    }

    private function buildColumnsFromRows(array $rows): array
    {
        if (empty($rows)) {
            return [];
        }

        $columns = [];
        foreach (array_keys($rows[0]) as $key) {
            $columns[] = ['key' => $key, 'label' => $this->humanize($key)];
        }

        return $columns;
    }

    private function quoteIdentifier(string $identifier): string
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }

    private function humanize(string $value): string
    {
        return ucwords(str_replace('_', ' ', $value));
    }

    private function buildReportId(string $table, string $kind, ?string $fieldA = null, ?string $fieldB = null): string
    {
        return trim(implode('__', array_filter([$table, $kind, $fieldA, $fieldB])));
    }

    private function looksLikeIdentifier(string $column): bool
    {
        $column = strtolower($column);
        return str_ends_with($column, '_id') || $column === 'id';
    }
}
