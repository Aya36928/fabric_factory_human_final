<?php

class InventoryService
{
    public static function getLowStockItems($conn, $limit = 0)
    {
        return fetch_low_stock_items($conn, $limit);
    }

    public static function syncLowStockNotifications($conn)
    {
        sync_low_stock_notification($conn);
    }
}
