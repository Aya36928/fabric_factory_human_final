
<?php

class InventoryController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new InventoryService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function lowStock()
    {
        $page_title    = 'المخزون المنخفض';
        $lowStockItems = [];
        $error         = '';

        try {
            $lowStockItems = $this->service->getLowStock();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('inventory/low_stock', compact('page_title', 'lowStockItems', 'error'));
    }
}