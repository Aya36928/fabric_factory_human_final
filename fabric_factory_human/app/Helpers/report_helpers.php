<?php

function report_table_exists(mysqli $conn, string $tableName): bool
{
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?"
    );
    $stmt->bind_param('s', $tableName);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return (int) ($result['total'] ?? 0) > 0;
}

function report_column_exists(mysqli $conn, string $tableName, string $columnName): bool
{
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?"
    );
    $stmt->bind_param('ss', $tableName, $columnName);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return (int) ($result['total'] ?? 0) > 0;
}

function report_safe_query(mysqli $conn, string $sql, ?string &$error): mysqli_result|false
{
    $result = $conn->query($sql);
    if ($result === false && $error === '') {
        $error = 'حدث خطأ أثناء تحميل التقرير.';
    }

    return $result;
}

function report_fetch_prepared_rows(mysqli $conn, string $sql, string $types, array $params, ?string &$error): array
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        if ($error === '') {
            $error = 'حدث خطأ أثناء تحميل التقرير.';
        }
        return [];
    }

    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    if (!$stmt->execute()) {
        if ($error === '') {
            $error = 'حدث خطأ أثناء تحميل التقرير.';
        }
        return [];
    }

    $result = $stmt->get_result();
    if ($result === false) {
        if ($error === '') {
            $error = 'حدث خطأ أثناء تحميل التقرير.';
        }
        return [];
    }

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

function report_fetch_rows(mysqli $conn, string $sql, ?string &$error): array
{
    $result = report_safe_query($conn, $sql, $error);
    if ($result === false) {
        return [];
    }

    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    return $rows;
}

function report_safe_count_table(mysqli $conn, string $tableName): int
{
    $result = $conn->query("SELECT COUNT(*) AS count FROM `{$tableName}`");
    return ($result !== false) ? (int) ($result->fetch_assoc()['count'] ?? 0) : 0;
}

function report_date_range_clause(string $column, string $from, string $to): string
{
    $conditions = [];

    if ($from !== '') {
        $conditions[] = "DATE({$column}) >= '" . addslashes($from) . "'";
    }

    if ($to !== '') {
        $conditions[] = "DATE({$column}) <= '" . addslashes($to) . "'";
    }

    return empty($conditions) ? '' : ' AND ' . implode(' AND ', $conditions);
}

function report_status_badge_class(string $status): string
{
    return match ($status) {
        'Active', 'IN' => 'success',
        'Stopped', 'WASTE' => 'danger',
        'Maintenance', 'OUT' => 'warning',
        'pending' => 'warning',
        'in_progress' => 'info',
        'completed' => 'success',
        'cancelled' => 'danger',
        default => 'info',
    };
}

function report_back_and_print_actions(): void
{
    echo '<div class="btn-group">';
    echo '<button type="button" class="btn btn-secondary no-print" onclick="printReportDocument(\'print\')"><i class="fas fa-print"></i> طباعة</button>';
    echo '<button type="button" class="btn btn-success no-print" onclick="printReportDocument(\'pdf\')"><i class="fas fa-file-pdf"></i> PDF</button>';
    echo '<a href="reports.php" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للتقارير</a>';
    echo '</div>';
}

function report_threshold_column(mysqli $conn): string
{
    return report_column_exists($conn, 'fabrics', 'minimum_quantity') ? 'minimum_quantity' : 'min_quantity';
}

function report_render_error(string $error): void
{
    if ($error === '') {
        return;
    }

    echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ' . h($error) . '</div>';
}

function report_value_format(mixed $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    if (is_numeric($value)) {
        return floor((float) $value) == (float) $value
            ? number_format((float) $value, 0, '.', ',')
            : number_format((float) $value, 2, '.', ',');
    }

    return (string) $value;
}
