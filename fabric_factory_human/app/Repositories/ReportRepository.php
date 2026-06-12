<?php

class ReportRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function getInventoryCount(): int
    {
        return $this->fetchScalarInt("SELECT COUNT(*) AS total FROM fabrics");
    }

    public function getLowStockCount(): int
    {
        return $this->fetchScalarInt(
            "SELECT COUNT(*) AS total
             FROM fabrics
             WHERE quantity <= CASE
                 WHEN minimum_quantity > 0 THEN minimum_quantity
                 ELSE min_quantity
             END"
        );
    }

    public function getProductionOrdersCount(): int
    {
        return $this->fetchScalarInt("SELECT COUNT(*) AS total FROM production_orders");
    }

    public function getReturnsCount(): int
    {
        return $this->fetchScalarInt("SELECT COUNT(*) AS total FROM returns");
    }

    public function getMovementDistribution(): array
    {
        $sql = "SELECT
                    CASE
                        WHEN type = 'IN' AND note LIKE 'RETURN:%' THEN 'RETURN'
                        ELSE type
                    END AS movement_type,
                    COUNT(*) AS total
                FROM stock_movements
                GROUP BY movement_type
                ORDER BY total DESC";

        return $this->fetchRows($sql);
    }

    public function getProductionStatusRows(): array
    {
        return $this->fetchRows(
            "SELECT status, COUNT(*) AS total
             FROM production_orders
             GROUP BY status
             ORDER BY total DESC"
        );
    }

    public function getTopFabrics(): array
    {
        return $this->fetchRows(
            "SELECT name, quantity
             FROM fabrics
             ORDER BY quantity DESC, name ASC
             LIMIT 5"
        );
    }

    public function getMonthlyReturnsAndWaste(): array
    {
        return $this->fetchRows(
            "SELECT month_key, SUM(returns_total) AS returns_total, SUM(waste_total) AS waste_total
             FROM (
                 SELECT DATE_FORMAT(date, '%Y-%m') AS month_key, COUNT(*) AS returns_total, 0 AS waste_total
                 FROM returns
                 GROUP BY DATE_FORMAT(date, '%Y-%m')
                 UNION ALL
                 SELECT DATE_FORMAT(date, '%Y-%m') AS month_key, 0 AS returns_total, COUNT(*) AS waste_total
                 FROM stock_movements
                 WHERE type = 'WASTE'
                 GROUP BY DATE_FORMAT(date, '%Y-%m')
             ) monthly_data
             GROUP BY month_key
             ORDER BY month_key DESC
             LIMIT 6"
        );
    }

    public function getInventoryRows(string $whereClause = ''): array
    {
        $thresholdColumn = report_threshold_column($this->connection);
        $sql = "SELECT fabric_id, name, type, quantity, unit_price,
                {$thresholdColumn} AS min_quantity,
                (quantity * unit_price) AS total_value
                FROM fabrics
                {$whereClause}
                ORDER BY name";

        return $this->fetchRows($sql);
    }

    public function getProductionLinesForReport(): array
    {
        return $this->fetchRows("SELECT line_id, name FROM production_lines ORDER BY name");
    }

    public function getProductionOrdersRows(array $filters): array
    {
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ((int) ($filters['line_id'] ?? 0) > 0) {
            $whereParts[] = "po.line_id = ?";
            $params[] = (int) $filters['line_id'];
            $types .= 'i';
        }
        if (($filters['from'] ?? '') !== '') {
            $whereParts[] = "DATE(po.start_date) >= ?";
            $params[] = $filters['from'];
            $types .= 's';
        }
        if (($filters['to'] ?? '') !== '') {
            $whereParts[] = "DATE(po.start_date) <= ?";
            $params[] = $filters['to'];
            $types .= 's';
        }

        $sql = "SELECT po.*, pl.name AS line_name, f.name AS fabric_name
                FROM production_orders po
                LEFT JOIN production_lines pl ON po.line_id = pl.line_id
                LEFT JOIN fabrics f ON po.fabric_id = f.fabric_id
                WHERE " . implode(' AND ', $whereParts) . "
                ORDER BY po.start_date DESC";

        return $this->fetchPreparedRows($sql, $types, $params);
    }

    public function getReturnsRows(array $filters): array
    {
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if (($filters['from'] ?? '') !== '') {
            $whereParts[] = "DATE(r.date) >= ?";
            $params[] = $filters['from'];
            $types .= 's';
        }
        if (($filters['to'] ?? '') !== '') {
            $whereParts[] = "DATE(r.date) <= ?";
            $params[] = $filters['to'];
            $types .= 's';
        }

        $sql = "SELECT r.*, f.name AS fabric_name
                FROM returns r
                LEFT JOIN fabrics f ON r.fabric_id = f.fabric_id
                WHERE " . implode(' AND ', $whereParts) . "
                ORDER BY r.date DESC";

        return $this->fetchPreparedRows($sql, $types, $params);
    }

    public function getStockMovementsRows(array $filters): array
    {
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        $movementType = (string) ($filters['type'] ?? '');
        if ($movementType !== '' && in_array($movementType, ['IN', 'OUT', 'WASTE', 'RETURN'], true)) {
            if ($movementType === 'RETURN') {
                $whereParts[] = "sm.type = 'IN' AND sm.note LIKE 'RETURN:%'";
            } else {
                $whereParts[] = "sm.type = ?";
                $params[] = $movementType;
                $types .= 's';
                if ($movementType === 'IN') {
                    $whereParts[] = "(sm.note IS NULL OR sm.note NOT LIKE 'RETURN:%')";
                }
            }
        }
        if (($filters['from'] ?? '') !== '') {
            $whereParts[] = "DATE(sm.date) >= ?";
            $params[] = $filters['from'];
            $types .= 's';
        }
        if (($filters['to'] ?? '') !== '') {
            $whereParts[] = "DATE(sm.date) <= ?";
            $params[] = $filters['to'];
            $types .= 's';
        }
        if (($filters['search'] ?? '') !== '') {
            $whereParts[] = "f.name LIKE ?";
            $params[] = '%' . $filters['search'] . '%';
            $types .= 's';
        }

        $sql = "SELECT sm.*, f.name AS fabric_name, u.name AS user_name
                FROM stock_movements sm
                LEFT JOIN fabrics f ON sm.fabric_id = f.fabric_id
                LEFT JOIN users u ON sm.user_id = u.user_id
                WHERE " . implode(' AND ', $whereParts) . "
                ORDER BY sm.date DESC";

        return $this->fetchPreparedRows($sql, $types, $params);
    }

    public function getWasteRows(array $filters): array
    {
        $whereParts = ["sm.type = 'WASTE'"];
        $params = [];
        $types = '';

        if (($filters['from'] ?? '') !== '') {
            $whereParts[] = "DATE(sm.date) >= ?";
            $params[] = $filters['from'];
            $types .= 's';
        }
        if (($filters['to'] ?? '') !== '') {
            $whereParts[] = "DATE(sm.date) <= ?";
            $params[] = $filters['to'];
            $types .= 's';
        }

        $sql = "SELECT sm.*, f.name AS fabric_name, f.unit_price,
                (sm.quantity * f.unit_price) AS waste_value
                FROM stock_movements sm
                LEFT JOIN fabrics f ON sm.fabric_id = f.fabric_id
                WHERE " . implode(' AND ', $whereParts) . "
                ORDER BY sm.date DESC";

        return $this->fetchPreparedRows($sql, $types, $params);
    }

    public function getLowStockRows(): array
    {
        $thresholdColumn = report_threshold_column($this->connection);
        $sql = "SELECT *, {$thresholdColumn} AS min_quantity
                FROM fabrics
                WHERE quantity <= {$thresholdColumn}
                ORDER BY quantity ASC";

        return $this->fetchRows($sql);
    }

    public function getProductionLinesSummaryRows(): array
    {
        $sql = "SELECT pl.*,
                COUNT(po.order_id) AS total_orders,
                SUM(po.quantity) AS total_quantity_produced
                FROM production_lines pl
                LEFT JOIN production_orders po ON pl.line_id = po.line_id
                GROUP BY pl.line_id
                ORDER BY pl.name";

        return $this->fetchRows($sql);
    }

    public function getFinishedProductsRows(array $filters): array
    {
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if (($filters['from'] ?? '') !== '') {
            $whereParts[] = "DATE(fp.production_date) >= ?";
            $params[] = $filters['from'];
            $types .= 's';
        }
        if (($filters['to'] ?? '') !== '') {
            $whereParts[] = "DATE(fp.production_date) <= ?";
            $params[] = $filters['to'];
            $types .= 's';
        }

        $sql = "SELECT fp.*, po.line_id, pl.name AS line_name
                FROM finished_products fp
                LEFT JOIN production_orders po ON fp.order_id = po.order_id
                LEFT JOIN production_lines pl ON po.line_id = pl.line_id
                WHERE " . implode(' AND ', $whereParts) . "
                ORDER BY fp.production_date DESC";

        return $this->fetchPreparedRows($sql, $types, $params);
    }

    public function costsTableExists(): bool
    {
        $stmt = $this->connection->prepare("SHOW TABLES LIKE 'costs'");
        if (!$stmt) {
            return false;
        }

        if (!$stmt->execute()) {
            return false;
        }

        $result = $stmt->get_result();
        return $result !== false && $result->num_rows > 0;
    }

    public function getCostsRows(): array
    {
        return $this->fetchRows("SELECT * FROM costs ORDER BY date DESC");
    }

    public function getCustomReportRows(string $reportType, array $filters): array
    {
        $fromDate = (string) ($filters['fromDate'] ?? '');
        $toDate = (string) ($filters['toDate'] ?? '');
        $keyword = (string) ($filters['keyword'] ?? '');

        return match ($reportType) {
            'inventory' => $this->getCustomInventoryRows($fromDate, $toDate, $keyword),
            'stock_movements' => $this->getCustomStockMovementRows($fromDate, $toDate, $keyword),
            'production_orders' => $this->getCustomProductionOrderRows($fromDate, $toDate, $keyword),
            'finished_products' => $this->getCustomFinishedProductRows($fromDate, $toDate, $keyword),
            'waste' => $this->getCustomWasteRows($fromDate, $toDate, $keyword),
            'returns' => $this->getCustomReturnRows($fromDate, $toDate, $keyword),
            default => ['columns' => [], 'rows' => []],
        };
    }

    private function fetchScalarInt(string $sql): int
    {
        $result = $this->connection->query($sql);
        if ($result === false) {
            return 0;
        }

        $row = $result->fetch_assoc();
        return (int) ($row['total'] ?? 0);
    }

    private function fetchRows(string $sql): array
    {
        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('حدث خطأ أثناء تحميل التقرير.');
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    private function fetchPreparedRows(string $sql, string $types, array $params): array
    {
        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            throw new RuntimeException('حدث خطأ أثناء تحميل التقرير.');
        }

        if ($types !== '' && $params !== []) {
            $stmt->bind_param($types, ...$params);
        }

        if (!$stmt->execute()) {
            throw new RuntimeException('حدث خطأ أثناء تحميل التقرير.');
        }

        $result = $stmt->get_result();
        if ($result === false) {
            throw new RuntimeException('حدث خطأ أثناء تحميل التقرير.');
        }

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        return $rows;
    }

    private function getCustomInventoryRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['الاسم' => 'name', 'النوع' => 'type', 'الكمية' => 'quantity', 'سعر الوحدة' => 'unit_price'];
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "name LIKE ?";
            $params[] = '%' . $keyword . '%';
            $types .= 's';
        }
        if (report_column_exists($this->connection, 'fabrics', 'created_at')) {
            if ($fromDate !== '') {
                $whereParts[] = "DATE(created_at) >= ?";
                $params[] = $fromDate;
                $types .= 's';
            }
            if ($toDate !== '') {
                $whereParts[] = "DATE(created_at) <= ?";
                $params[] = $toDate;
                $types .= 's';
            }
        }

        $rows = $this->fetchPreparedRows(
            "SELECT name, type, quantity, unit_price
             FROM fabrics
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function getCustomStockMovementRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['التاريخ' => 'date', 'القماش' => 'fabric_name', 'النوع' => 'type', 'الكمية' => 'quantity'];
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "(f.name LIKE ? OR sm.type LIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
            $types .= 'ss';
        }
        if ($fromDate !== '') {
            $whereParts[] = "DATE(sm.date) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        if ($toDate !== '') {
            $whereParts[] = "DATE(sm.date) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }

        $rows = $this->fetchPreparedRows(
            "SELECT sm.date, f.name AS fabric_name, sm.type, sm.quantity, sm.note
             FROM stock_movements sm
             LEFT JOIN fabrics f ON sm.fabric_id = f.fabric_id
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function getCustomProductionOrderRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['رقم الأمر' => 'order_id', 'خط الإنتاج' => 'line_name', 'القماش' => 'fabric_name', 'الكمية' => 'quantity', 'تاريخ البدء' => 'start_date'];
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "(pl.name LIKE ? OR f.name LIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
            $types .= 'ss';
        }
        if ($fromDate !== '') {
            $whereParts[] = "DATE(po.start_date) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        if ($toDate !== '') {
            $whereParts[] = "DATE(po.start_date) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }

        $rows = $this->fetchPreparedRows(
            "SELECT po.order_id, pl.name AS line_name, f.name AS fabric_name, po.quantity, po.start_date
             FROM production_orders po
             LEFT JOIN production_lines pl ON po.line_id = pl.line_id
             LEFT JOIN fabrics f ON po.fabric_id = f.fabric_id
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function getCustomFinishedProductRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['اسم المنتج' => 'name', 'الكمية' => 'quantity', 'تاريخ الإنتاج' => 'production_date'];
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "name LIKE ?";
            $params[] = '%' . $keyword . '%';
            $types .= 's';
        }
        if ($fromDate !== '') {
            $whereParts[] = "DATE(production_date) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        if ($toDate !== '') {
            $whereParts[] = "DATE(production_date) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }

        $rows = $this->fetchPreparedRows(
            "SELECT name, quantity, production_date
             FROM finished_products
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function getCustomWasteRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['التاريخ' => 'date', 'القماش' => 'fabric_name', 'الكمية' => 'quantity'];
        $whereParts = ["sm.type = 'WASTE'"];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "f.name LIKE ?";
            $params[] = '%' . $keyword . '%';
            $types .= 's';
        }
        if ($fromDate !== '') {
            $whereParts[] = "DATE(sm.date) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        if ($toDate !== '') {
            $whereParts[] = "DATE(sm.date) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }

        $rows = $this->fetchPreparedRows(
            "SELECT sm.date, f.name AS fabric_name, sm.quantity
             FROM stock_movements sm
             LEFT JOIN fabrics f ON sm.fabric_id = f.fabric_id
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }

    private function getCustomReturnRows(string $fromDate, string $toDate, string $keyword): array
    {
        $columns = ['اسم العنصر' => 'item_name', 'الكمية' => 'quantity', 'السبب' => 'reason', 'التاريخ' => 'date'];
        $whereParts = ['1=1'];
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $whereParts[] = "(item_name LIKE ? OR reason LIKE ?)";
            $params[] = '%' . $keyword . '%';
            $params[] = '%' . $keyword . '%';
            $types .= 'ss';
        }
        if ($fromDate !== '') {
            $whereParts[] = "DATE(date) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        if ($toDate !== '') {
            $whereParts[] = "DATE(date) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }

        $rows = $this->fetchPreparedRows(
            "SELECT item_name, quantity, reason, date
             FROM returns
             WHERE " . implode(' AND ', $whereParts),
            $types,
            $params
        );

        return ['columns' => $columns, 'rows' => $rows];
    }
}
