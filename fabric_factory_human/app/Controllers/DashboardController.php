<?php

class DashboardController
{
    private $service;

    public function __construct()
    {
        global $conn;
        $this->service = new DashboardService($conn);
    }

    public function index()
    {
        $page_title = 'لوحة التحكم';

        try {
            $data             = $this->service->getDashboardData();
            $stats            = $data['stats'];
            $lowStockItems    = $data['lowStockItems'];
            $recentActivities = $data['recentActivities'];
            $productionLines  = $data['productionLines'];
        } catch (Exception $e) {
            $stats = [
                'fabrics'          => 0,
                'production_lines' => 0,
                'low_stock'        => 0,
                'today_production' => 0,
                'suppliers'        => 0,
                'today_movements'  => 0,
            ];
            $lowStockItems = $recentActivities = $productionLines = [];
        }

        View::render('dashboard/index', compact('page_title', 'stats', 'lowStockItems', 'recentActivities', 'productionLines'));
    }
}
