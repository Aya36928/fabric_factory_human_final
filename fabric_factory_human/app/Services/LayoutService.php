<?php

class LayoutService
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getHeaderData()
    {
        sync_low_stock_notification($this->conn);

        return [
            'globalLowStockCount'       => low_stock_count($this->conn),
            'globalUnreadNotifications' => unread_notification_count($this->conn),
        ];
    }
}
