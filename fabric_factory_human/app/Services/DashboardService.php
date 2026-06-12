<?php

class DashboardService
{
    private $repo;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->repo = new DashboardRepository($conn);
    }

    public function getDashboardData()
    {
        $today         = date('Y-m-d');
        $lowStockItems = fetch_low_stock_items($this->conn, 5);
        $activities    = $this->repo->getRecentActivities(10);
        $lines         = $this->repo->getProductionLineStatuses();

        foreach ($activities as &$row) {
            $t = strtolower($row['type']);
            $row['badge_class'] = $t === 'in' ? 'success' : ($t === 'out' ? 'warning' : 'danger');
        }
        unset($row);

        foreach ($lines as &$line) {
            $line['status_class'] = $line['status'] === 'Active' ? 'success'
                : ($line['status'] === 'Maintenance' ? 'warning' : 'danger');
        }
        unset($line);

        return [
            'stats' => [
                'fabrics'          => $this->repo->countFabrics(),
                'production_lines' => $this->repo->countProductionLines(),
                'low_stock'        => count($lowStockItems),
                'today_production' => $this->repo->getTodayProduction($today),
                'suppliers'        => $this->repo->countSuppliers(),
                'today_movements'  => $this->repo->getTodayMovements($today),
            ],
            'lowStockItems'    => $lowStockItems,
            'recentActivities' => $activities,
            'productionLines'  => $lines,
        ];
    }
}
