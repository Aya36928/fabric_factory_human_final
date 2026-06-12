<?php

class ReportService
{
    private ReportRepository $reportRepository;

    public function __construct(mysqli $connection, ?ReportRepository $reportRepository = null)
    {
        $this->reportRepository = $reportRepository ?? new ReportRepository($connection);
    }

    public function getReportCards(): array
    {
        return [
            ['title' => 'تقرير المخزون الحالي', 'file' => 'report_inventory.php', 'icon' => 'fa-boxes-stacked', 'description' => 'عرض الكميات الحالية وقيمة المخزون والحالة لكل نوع قماش.'],
            ['title' => 'تقرير حركة المخزون', 'file' => 'report_stock_movements.php', 'icon' => 'fa-right-left', 'description' => 'متابعة الإدخال والإخراج والهدر مع فلاتر التاريخ والنوع.'],
            ['title' => 'تقرير المخزون المنخفض', 'file' => 'report_low_stock.php', 'icon' => 'fa-triangle-exclamation', 'description' => 'عرض العناصر التي وصلت إلى الحد الأدنى أو أقل من المخزون.'],
            ['title' => 'تقرير الفاقد والهدر', 'file' => 'report_waste.php', 'icon' => 'fa-trash', 'description' => 'تحليل الكميات المهدرة وقيمتها المالية حسب التاريخ.'],
            ['title' => 'تقرير خطوط الإنتاج', 'file' => 'report_production_lines.php', 'icon' => 'fa-industry', 'description' => 'مراجعة حالة الخطوط وعدد الأوامر وإجمالي الإنتاج.'],
            ['title' => 'تقرير أوامر الإنتاج', 'file' => 'report_production_orders.php', 'icon' => 'fa-list-check', 'description' => 'عرض تفاصيل أوامر الإنتاج مع الخط والقماش المستخدم.'],
            ['title' => 'تقرير المنتجات النهائية', 'file' => 'report_finished_products.php', 'icon' => 'fa-box-open', 'description' => 'مراجعة المنتجات النهائية والكميات المنتجة وتواريخ الإنتاج.'],
            ['title' => 'تقرير التكاليف', 'file' => 'report_costs.php', 'icon' => 'fa-money-bill-wave', 'description' => 'متابعة تكاليف الدفعات والإنتاج إذا كانت بيانات التكاليف متوفرة.'],
            ['title' => 'تقرير المرتجعات', 'file' => 'report_returns.php', 'icon' => 'fa-rotate-left', 'description' => 'عرض المرتجعات والكميات والأسباب مع فلاتر التاريخ.'],
            ['title' => 'تقرير مخصص', 'file' => 'report_custom.php', 'icon' => 'fa-sliders', 'description' => 'إنشاء تقرير حسب النوع وفترة التاريخ وكلمة البحث.'],
        ];
    }

    public function getReportsDashboardData(): array
    {
        $movementDistribution = $this->reportRepository->getMovementDistribution();
        $productionStatusRows = $this->reportRepository->getProductionStatusRows();
        $topFabrics = $this->reportRepository->getTopFabrics();
        $monthlyRaw = array_reverse($this->reportRepository->getMonthlyReturnsAndWaste());

        return [
            'inventoryCount' => $this->reportRepository->getInventoryCount(),
            'lowStockCount' => $this->reportRepository->getLowStockCount(),
            'productionOrdersCount' => $this->reportRepository->getProductionOrdersCount(),
            'returnsCount' => $this->reportRepository->getReturnsCount(),
            'movementDistribution' => $movementDistribution,
            'movementLabels' => [
                'IN' => 'إدخال',
                'OUT' => 'إخراج',
                'WASTE' => 'هدر',
                'RETURN' => 'مرتجع',
            ],
            'productionStatusRows' => $productionStatusRows,
            'productionStatusLabels' => [
                'pending' => 'قيد الانتظار',
                'in_progress' => 'جارٍ التنفيذ',
                'completed' => 'مكتمل',
                'cancelled' => 'ملغى',
            ],
            'topFabrics' => $topFabrics,
            'monthlyRaw' => $monthlyRaw,
            'maxMovementValue' => max(array_map(static fn(array $row): int => (int) $row['total'], $movementDistribution) ?: [1]),
            'maxProductionStatusValue' => max(array_map(static fn(array $row): int => (int) $row['total'], $productionStatusRows) ?: [1]),
            'maxFabricQuantity' => max(array_map(static fn(array $row): float => (float) $row['quantity'], $topFabrics) ?: [1]),
            'maxMonthlyValue' => max(array_map(static fn(array $row): int => max((int) $row['returns_total'], (int) $row['waste_total']), $monthlyRaw) ?: [1]),
            'reportCards' => $this->getReportCards(),
        ];
    }

    public function getInventoryReportData(string $fromDate, string $toDate): array
    {
        global $conn;
        $hasCreatedAt = report_column_exists($conn, 'fabrics', 'created_at');
        $where = ' WHERE 1=1 ';
        if ($hasCreatedAt) {
            $where .= report_date_range_clause('created_at', $fromDate, $toDate);
        }

        $rows = $this->reportRepository->getInventoryRows($where);
        $totalValue = array_sum(array_map(static fn(array $row): float => (float) $row['total_value'], $rows));
        $lowStockCount = count(array_filter($rows, static fn(array $row): bool => (int) $row['quantity'] <= (int) $row['min_quantity']));
        $topQuantityRows = $rows;
        usort($topQuantityRows, static fn(array $a, array $b): int => (float) $b['quantity'] <=> (float) $a['quantity']);
        $topQuantityRows = array_slice($topQuantityRows, 0, 5);

        return [
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'hasCreatedAt' => $hasCreatedAt,
            'rows' => $rows,
            'totalCount' => count($rows),
            'totalValue' => $totalValue,
            'lowStockCount' => $lowStockCount,
            'topQuantityRows' => $topQuantityRows,
            'maxTopQuantity' => max(array_map(static fn(array $row): float => (float) $row['quantity'], $topQuantityRows) ?: [1]),
        ];
    }

    public function getProductionOrdersReportData(array $filters): array
    {
        global $conn;
        require_once ROOT_PATH . '/database/migrations/production_orders_migration.php';
        ensure_production_order_status_column($conn);

        $rows = $this->reportRepository->getProductionOrdersRows($filters);
        $ordersByStatus = [];
        foreach ($rows as $row) {
            $status = $row['status'] ?? 'pending';
            $ordersByStatus[$status] = ($ordersByStatus[$status] ?? 0) + 1;
        }

        return [
            'lineRows' => $this->reportRepository->getProductionLinesForReport(),
            'rows' => $rows,
            'ordersByStatus' => $ordersByStatus,
            'statusLabels' => [
                'pending' => 'قيد الانتظار',
                'in_progress' => 'جارٍ التنفيذ',
                'completed' => 'مكتمل',
                'cancelled' => 'ملغى',
            ],
            'maxOrderStatus' => max(array_values($ordersByStatus) ?: [1]),
        ];
    }

    public function getReturnsReportData(array $filters): array
    {
        global $conn;
        require_once ROOT_PATH . '/database/migrations/returns_migration.php';
        ensure_returns_table($conn);

        $rows = $this->reportRepository->getReturnsRows($filters);
        $returnsByFabric = [];
        foreach ($rows as $row) {
            $fabricName = $row['fabric_name'] ?: $row['item_name'];
            $returnsByFabric[$fabricName] = ($returnsByFabric[$fabricName] ?? 0) + (float) ($row['quantity'] ?? 0);
        }
        arsort($returnsByFabric);
        $returnsByFabric = array_slice($returnsByFabric, 0, 5, true);

        return [
            'rows' => $rows,
            'totalReturns' => count($rows),
            'totalQuantity' => array_sum(array_map(static fn(array $row): int => (int) $row['quantity'], $rows)),
            'returnsByFabric' => $returnsByFabric,
            'maxReturnFabricValue' => max(array_values($returnsByFabric) ?: [1]),
        ];
    }

    public function getStockMovementsReportData(array $filters): array
    {
        global $conn;
        require_once ROOT_PATH . '/database/migrations/stock_movements_migration.php';
        ensure_stock_movement_note_column($conn);

        $rows = $this->reportRepository->getStockMovementsRows($filters);

        $totalIn = 0;
        $totalOut = 0;
        $totalWaste = 0;
        $totalReturns = 0;

        foreach ($rows as $row) {
            $isReturnMovement = str_starts_with((string) ($row['note'] ?? ''), 'RETURN:');
            if ($isReturnMovement) {
                $totalReturns += (int) $row['quantity'];
            } elseif ($row['type'] === 'IN') {
                $totalIn += (int) $row['quantity'];
            } elseif ($row['type'] === 'OUT') {
                $totalOut += (int) $row['quantity'];
            } elseif ($row['type'] === 'WASTE') {
                $totalWaste += (int) $row['quantity'];
            }
        }

        $movementChartRows = [
            ['label' => 'إدخال', 'value' => $totalIn, 'class' => ''],
            ['label' => 'إخراج', 'value' => $totalOut, 'class' => 'accent'],
            ['label' => 'هدر', 'value' => $totalWaste, 'class' => 'warning-fill'],
            ['label' => 'مرتجع', 'value' => $totalReturns, 'class' => 'success'],
        ];
        $movementChartRows = array_values(array_filter($movementChartRows, static fn(array $row): bool => $row['value'] > 0));

        return [
            'rows' => $rows,
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'totalWaste' => $totalWaste,
            'totalReturns' => $totalReturns,
            'movementChartRows' => $movementChartRows,
            'maxMovementValue' => max(array_map(static fn(array $row): int => (int) $row['value'], $movementChartRows) ?: [1]),
        ];
    }

    public function getWasteReportData(array $filters): array
    {
        $rows = $this->reportRepository->getWasteRows($filters);
        $wasteByFabric = [];

        foreach ($rows as $row) {
            $name = $row['fabric_name'] ?? 'غير معروف';
            $wasteByFabric[$name] = ($wasteByFabric[$name] ?? 0) + (float) ($row['quantity'] ?? 0);
        }

        arsort($wasteByFabric);
        $wasteByFabric = array_slice($wasteByFabric, 0, 5, true);

        return [
            'rows' => $rows,
            'totalWasteValue' => array_sum(array_map(static fn(array $row): float => (float) ($row['waste_value'] ?? 0), $rows)),
            'wasteByFabric' => $wasteByFabric,
            'maxWasteQuantity' => max(array_values($wasteByFabric) ?: [1]),
        ];
    }

    public function getLowStockReportData(): array
    {
        $rows = $this->reportRepository->getLowStockRows();
        $topShortageRows = array_slice($rows, 0, 5);

        return [
            'rows' => $rows,
            'lowStockCount' => count($rows),
            'topShortageRows' => $topShortageRows,
            'maxShortage' => max(array_map(
                static fn(array $row): float => max(0, (float) $row['min_quantity'] - (float) $row['quantity']),
                $topShortageRows
            ) ?: [1]),
        ];
    }

    public function getProductionLinesReportData(): array
    {
        $rows = $this->reportRepository->getProductionLinesSummaryRows();
        $activeCount = count(array_filter($rows, static fn(array $row): bool => ($row['status'] ?? '') === 'Active'));
        $stoppedCount = count(array_filter($rows, static fn(array $row): bool => ($row['status'] ?? '') === 'Stopped'));
        $maintenanceCount = count(array_filter($rows, static fn(array $row): bool => ($row['status'] ?? '') === 'Maintenance'));
        $topLineRows = $rows;

        usort($topLineRows, static fn(array $a, array $b): int => (float) ($b['total_quantity_produced'] ?? 0) <=> (float) ($a['total_quantity_produced'] ?? 0));
        $topLineRows = array_slice($topLineRows, 0, 5);

        return [
            'rows' => $rows,
            'activeCount' => $activeCount,
            'stoppedCount' => $stoppedCount,
            'maintenanceCount' => $maintenanceCount,
            'topLineRows' => $topLineRows,
            'maxLineOutput' => max(array_map(static fn(array $row): float => (float) ($row['total_quantity_produced'] ?? 0), $topLineRows) ?: [1]),
        ];
    }

    public function getFinishedProductsReportData(array $filters): array
    {
        $rows = $this->reportRepository->getFinishedProductsRows($filters);
        $productsByLine = [];

        foreach ($rows as $row) {
            $lineName = $row['line_name'] ?? 'غير محدد';
            $productsByLine[$lineName] = ($productsByLine[$lineName] ?? 0) + (float) ($row['quantity'] ?? 0);
        }

        arsort($productsByLine);
        $productsByLine = array_slice($productsByLine, 0, 5, true);

        return [
            'rows' => $rows,
            'totalProducts' => count($rows),
            'totalQuantity' => array_sum(array_map(static fn(array $row): int => (int) ($row['quantity'] ?? 0), $rows)),
            'productsByLine' => $productsByLine,
            'maxProductsByLine' => max(array_values($productsByLine) ?: [1]),
        ];
    }

    public function getCostsCreateSql(): string
    {
        return "CREATE TABLE costs (
    cost_id INT AUTO_INCREMENT PRIMARY KEY,
    cost_type VARCHAR(100) NOT NULL,
    batch_number VARCHAR(100),
    product_name VARCHAR(255),
    quantity INT DEFAULT 0,
    price DECIMAL(10,2) DEFAULT 0,
    date DATE NOT NULL
)";
    }

    public function getCostsReportData(): array
    {
        $costsTableExists = $this->reportRepository->costsTableExists();
        $rows = $costsTableExists ? $this->reportRepository->getCostsRows() : [];
        $costByType = [];

        foreach ($rows as $row) {
            $type = $row['cost_type'] ?? 'غير محدد';
            $costByType[$type] = ($costByType[$type] ?? 0) + (float) ($row['price'] ?? 0);
        }

        arsort($costByType);
        $costByType = array_slice($costByType, 0, 5, true);

        return [
            'rows' => $rows,
            'totalCosts' => array_sum(array_map(static fn(array $row): float => (float) ($row['price'] ?? 0), $rows)),
            'costByType' => $costByType,
            'maxCostTypeValue' => max(array_values($costByType) ?: [1]),
            'costsTableExists' => $costsTableExists,
            'createCostsSql' => $this->getCostsCreateSql(),
        ];
    }

    public function getCustomReportData(array $filters): array
    {
        global $conn;
        require_once ROOT_PATH . '/database/migrations/returns_migration.php';
        require_once ROOT_PATH . '/database/migrations/stock_movements_migration.php';
        require_once ROOT_PATH . '/database/migrations/production_orders_migration.php';
        ensure_returns_table($conn);
        ensure_stock_movement_note_column($conn);
        ensure_production_order_status_column($conn);

        if (!($filters['submitted'] ?? false) || ($filters['reportType'] ?? '') === '') {
            return [
                'rows' => [],
                'columns' => [],
                'resultCount' => 0,
                'chartTitle' => '',
                'chartSubtitle' => '',
                'chartPill' => '',
                'chartRows' => [],
                'chartMaxValue' => 1,
                'secondaryMetricLabel' => '',
                'secondaryMetricValue' => null,
            ];
        }

        $reportType = (string) ($filters['reportType'] ?? '');
        $result = $this->reportRepository->getCustomReportRows($reportType, $filters);
        $rows = $result['rows'];
        $columns = $result['columns'];
        $chartRows = [];
        $chartTitle = '';
        $chartSubtitle = '';
        $chartPill = '';
        $secondaryMetricLabel = '';
        $secondaryMetricValue = null;

        switch ($reportType) {
            case 'inventory':
                $chartTitle = 'أعلى الأصناف في المخزون';
                $chartSubtitle = 'الكميات الحالية ضمن نتائج التقرير.';
                $chartPill = 'مخزون';
                $secondaryMetricLabel = 'إجمالي الكمية';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                usort($rows, static fn(array $a, array $b): int => (float) ($b['quantity'] ?? 0) <=> (float) ($a['quantity'] ?? 0));
                foreach (array_slice($rows, 0, 5) as $row) {
                    $chartRows[] = ['label' => (string) ($row['name'] ?? 'غير معروف'), 'value' => (float) ($row['quantity'] ?? 0), 'class' => 'success'];
                }
                break;
            case 'stock_movements':
                $chartTitle = 'توزيع الحركات';
                $chartSubtitle = 'إجمالي الكميات حسب نوع الحركة ضمن الفلتر الحالي.';
                $chartPill = 'حركات';
                $secondaryMetricLabel = 'إجمالي الكمية';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                $movementTotals = [];
                foreach ($rows as $row) {
                    $isReturn = str_starts_with((string) ($row['note'] ?? ''), 'RETURN:');
                    $typeKey = $isReturn ? 'RETURN' : (string) ($row['type'] ?? '');
                    $movementTotals[$typeKey] = ($movementTotals[$typeKey] ?? 0) + (float) ($row['quantity'] ?? 0);
                }
                $movementLabels = ['IN' => 'إدخال', 'OUT' => 'إخراج', 'WASTE' => 'هدر', 'RETURN' => 'مرتجع'];
                $movementClasses = ['IN' => '', 'OUT' => 'accent', 'WASTE' => 'warning-fill', 'RETURN' => 'success'];
                foreach ($movementTotals as $typeKey => $value) {
                    $chartRows[] = ['label' => $movementLabels[$typeKey] ?? $typeKey, 'value' => $value, 'class' => $movementClasses[$typeKey] ?? ''];
                }
                break;
            case 'production_orders':
                $chartTitle = 'الأوامر حسب خط الإنتاج';
                $chartSubtitle = 'عدد أوامر الإنتاج داخل النتائج الحالية.';
                $chartPill = 'إنتاج';
                $secondaryMetricLabel = 'إجمالي الكمية';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                $lineTotals = [];
                foreach ($rows as $row) { $lineTotals[(string)($row['line_name'] ?? 'غير محدد')] = ($lineTotals[(string)($row['line_name'] ?? 'غير محدد')] ?? 0) + 1; }
                arsort($lineTotals);
                foreach (array_slice($lineTotals, 0, 5, true) as $lineName => $count) { $chartRows[] = ['label' => $lineName, 'value' => $count, 'class' => 'accent']; }
                break;
            case 'finished_products':
                $chartTitle = 'الإنتاج حسب المنتج';
                $chartSubtitle = 'أعلى المنتجات النهائية ضمن نتائج التقرير.';
                $chartPill = 'نهائي';
                $secondaryMetricLabel = 'إجمالي الكمية';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                $productTotals = [];
                foreach ($rows as $row) { $productTotals[(string)($row['name'] ?? 'غير محدد')] = ($productTotals[(string)($row['name'] ?? 'غير محدد')] ?? 0) + (float) ($row['quantity'] ?? 0); }
                arsort($productTotals);
                foreach (array_slice($productTotals, 0, 5, true) as $productName => $quantity) { $chartRows[] = ['label' => $productName, 'value' => $quantity, 'class' => 'success']; }
                break;
            case 'waste':
                $chartTitle = 'الهدر حسب القماش';
                $chartSubtitle = 'إجمالي الكمية المهدرة لكل قماش ضمن الفترة المحددة.';
                $chartPill = 'هدر';
                $secondaryMetricLabel = 'إجمالي الكمية المهدرة';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                $wasteTotals = [];
                foreach ($rows as $row) { $wasteTotals[(string)($row['fabric_name'] ?? 'غير معروف')] = ($wasteTotals[(string)($row['fabric_name'] ?? 'غير معروف')] ?? 0) + (float) ($row['quantity'] ?? 0); }
                arsort($wasteTotals);
                foreach (array_slice($wasteTotals, 0, 5, true) as $fabricName => $quantity) { $chartRows[] = ['label' => $fabricName, 'value' => $quantity, 'class' => 'warning-fill']; }
                break;
            case 'returns':
                $chartTitle = 'المرتجعات حسب العنصر';
                $chartSubtitle = 'أعلى العناصر من حيث الكمية المرتجعة.';
                $chartPill = 'مرتجعات';
                $secondaryMetricLabel = 'إجمالي الكمية المرتجعة';
                $secondaryMetricValue = array_sum(array_map(static fn(array $row): float => (float) ($row['quantity'] ?? 0), $rows));
                $returnTotals = [];
                foreach ($rows as $row) { $returnTotals[(string)($row['item_name'] ?? 'غير معروف')] = ($returnTotals[(string)($row['item_name'] ?? 'غير معروف')] ?? 0) + (float) ($row['quantity'] ?? 0); }
                arsort($returnTotals);
                foreach (array_slice($returnTotals, 0, 5, true) as $itemName => $quantity) { $chartRows[] = ['label' => $itemName, 'value' => $quantity, 'class' => 'success']; }
                break;
        }

        return [
            'rows' => $result['rows'],
            'columns' => $columns,
            'resultCount' => count($result['rows']),
            'chartTitle' => $chartTitle,
            'chartSubtitle' => $chartSubtitle,
            'chartPill' => $chartPill,
            'chartRows' => $chartRows,
            'chartMaxValue' => max(array_map(static fn(array $row): float => (float) $row['value'], $chartRows) ?: [1]),
            'secondaryMetricLabel' => $secondaryMetricLabel,
            'secondaryMetricValue' => $secondaryMetricValue,
        ];
    }
}
