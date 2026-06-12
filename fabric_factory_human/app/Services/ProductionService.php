<?php

require_once ROOT_PATH . '/database/migrations/production_orders_migration.php';

class ProductionService
{
    public static function ensureOrderStatusColumn(mysqli $conn): bool
    {
        return ensure_production_order_status_column($conn);
    }
}
