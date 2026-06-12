<?php

function ensure_production_order_status_column(mysqli $conn): bool
{
    $check = $conn->query("
        SELECT COUNT(*) AS total
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'production_orders'
          AND COLUMN_NAME = 'status'
    ");

    if ($check !== false) {
        $row = $check->fetch_assoc();
        if ((int) ($row['total'] ?? 0) > 0) {
            return true;
        }
    }

    $sql = "ALTER TABLE production_orders
            ADD COLUMN status ENUM('pending','in_progress','completed','cancelled')
            DEFAULT 'pending' AFTER end_date";

    return (bool) $conn->query($sql);
}
