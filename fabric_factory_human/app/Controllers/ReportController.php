<?php

class ReportController
{
    private $service;

    public function __construct()
    {
        global $conn;
        require_once APP_PATH . '/Helpers/report_helpers.php';
        $this->service = new ReportService($conn);
    }

    public function index()
    {
        $page_title = 'التقارير';
        $data = $this->service->getReportsDashboardData();
        View::render('reports/index', array_merge(['page_title' => $page_title], $data));
    }

    public function viewReport()
    {
        global $conn;
        require_once APP_PATH . '/Helpers/report_engine.php';

        $reportId = trim($_GET['report'] ?? '');
        $filters  = [
            'start_date' => $_GET['start_date'] ?? '',
            'end_date'   => $_GET['end_date']   ?? '',
        ];

        $engine = new ReportEngine($conn);
        $def    = $engine->getReportDefinition($reportId);

        if (!$def) {
            header('Location: ' . PUBLIC_URL . '/reports/index.php');
            exit();
        }

        $reportData = $engine->executeReport($reportId, $filters);

        if (!$reportData) {
            header('Location: ' . PUBLIC_URL . '/reports/index.php');
            exit();
        }

        $page_title = 'معاينة التقرير';
        View::render('reports/view_report', compact('page_title', 'reportData', 'reportId'));
    }

    public function exportPdf()
    {
        global $conn;
        require_once APP_PATH . '/Helpers/report_engine.php';
        require_once APP_PATH . '/Helpers/report_pdf.php';

        $reportId   = $_GET['report'] ?? '';
        $filters    = [
            'start_date' => $_GET['start_date'] ?? '',
            'end_date'   => $_GET['end_date']   ?? '',
        ];

        $engine     = new ReportEngine($conn);
        $reportData = $engine->executeReport($reportId, $filters);

        if (!$reportData) {
            header('Location: ' . PUBLIC_URL . '/reports/index.php');
            exit();
        }

        ReportPdfExporter::stream($reportData);
    }

    public function createInfo()
    {
        $page_title = 'آلية التقارير الذكية';
        View::render('reports/create_info', compact('page_title'));
    }

    public function inventory()
    {
        $page_title = 'تقرير - المخزون الحالي';
        $error      = '';

        try {
            $data = $this->service->getInventoryReportData(
                trim($_GET['from'] ?? ''), trim($_GET['to'] ?? '')
            );
        } catch (Exception $e) {
            $data  = ['fromDate' => '', 'toDate' => '', 'hasCreatedAt' => false, 'rows' => [], 'totalCount' => 0, 'totalValue' => 0, 'lowStockCount' => 0, 'topQuantityRows' => [], 'maxTopQuantity' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/inventory', array_merge(['page_title' => $page_title, 'error' => $error], $data));
    }

    public function productionOrders()
    {
        checkRole(['DeputyManager', 'FactoryManager']);
        $page_title = 'تقرير - أوامر الإنتاج';
        $error      = '';
        $filters    = ['from' => trim($_GET['from'] ?? ''), 'to' => trim($_GET['to'] ?? ''), 'line_id' => request_int($_GET, 'line_id')];

        try {
            $data = $this->service->getProductionOrdersReportData($filters);
        } catch (Exception $e) {
            $data  = ['lineRows' => [], 'rows' => [], 'ordersByStatus' => [], 'statusLabels' => [], 'maxOrderStatus' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/production_orders', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }

    public function returns()
    {
        $page_title = 'تقرير - المرتجعات';
        $error      = '';
        $filters    = ['from' => trim($_GET['from'] ?? ''), 'to' => trim($_GET['to'] ?? '')];

        try {
            $data = $this->service->getReturnsReportData($filters);
        } catch (Exception $e) {
            $data  = ['rows' => [], 'totalReturns' => 0, 'totalQuantity' => 0, 'returnsByFabric' => [], 'maxReturnFabricValue' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/returns', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }

    public function stockMovements()
    {
        $page_title = 'تقرير - حركة المخزون';
        $error      = '';
        $filters    = [
            'from'   => trim($_GET['from']   ?? ''),
            'to'     => trim($_GET['to']     ?? ''),
            'type'   => trim($_GET['type']   ?? ''),
            'search' => trim($_GET['search'] ?? ''),
        ];

        try {
            $data = $this->service->getStockMovementsReportData($filters);
        } catch (Exception $e) {
            $data  = ['rows' => [], 'totalIn' => 0, 'totalOut' => 0, 'totalWaste' => 0, 'totalReturns' => 0, 'movementChartRows' => [], 'maxMovementValue' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/stock_movements', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }

    public function waste()
    {
        checkRole(['Accountant', 'FactoryManager']);
        $page_title = 'تقرير - الفاقد والهدر';
        $error      = '';
        $filters    = ['from' => trim($_GET['from'] ?? ''), 'to' => trim($_GET['to'] ?? '')];

        try {
            $data = $this->service->getWasteReportData($filters);
        } catch (Exception $e) {
            $data  = ['rows' => [], 'totalWasteValue' => 0, 'wasteByFabric' => [], 'maxWasteQuantity' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/waste', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }

    public function lowStock()
    {
        $page_title = 'تقرير - المخزون المنخفض';
        $error      = '';

        try {
            $data = $this->service->getLowStockReportData();
        } catch (Exception $e) {
            $data  = ['rows' => [], 'topShortageRows' => [], 'maxShortage' => 1, 'lowStockCount' => 0];
            $error = $e->getMessage();
        }

        View::render('reports/low_stock', array_merge(['page_title' => $page_title, 'error' => $error], $data));
    }

    public function productionLines()
    {
        checkRole(['DeputyManager', 'FactoryManager']);
        $page_title = 'تقرير - خطوط الإنتاج';
        $error      = '';

        try {
            $data = $this->service->getProductionLinesReportData();
        } catch (Exception $e) {
            $data  = ['rows' => [], 'activeCount' => 0, 'stoppedCount' => 0, 'maintenanceCount' => 0, 'topLineRows' => [], 'maxLineOutput' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/production_lines', array_merge(['page_title' => $page_title, 'error' => $error], $data));
    }

    public function finishedProducts()
    {
        $page_title = 'تقرير - المنتجات النهائية';
        $error      = '';
        $filters    = ['from' => trim($_GET['from'] ?? ''), 'to' => trim($_GET['to'] ?? '')];

        try {
            $data = $this->service->getFinishedProductsReportData($filters);
        } catch (Exception $e) {
            $data  = ['rows' => [], 'totalProducts' => 0, 'totalQuantity' => 0, 'productsByLine' => [], 'maxProductsByLine' => 1];
            $error = $e->getMessage();
        }

        View::render('reports/finished_products', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }

    public function costs()
    {
        checkRole(['Accountant', 'FactoryManager']);
        $page_title = 'تقرير - التكاليف';
        $error      = '';

        try {
            $data = $this->service->getCostsReportData();
        } catch (Exception $e) {
            $data  = ['rows' => [], 'totalCosts' => 0, 'costByType' => [], 'maxCostTypeValue' => 1, 'costsTableExists' => false, 'createCostsSql' => $this->service->getCostsCreateSql()];
            $error = $e->getMessage();
        }

        View::render('reports/costs', array_merge(['page_title' => $page_title, 'error' => $error], $data));
    }

    public function custom()
    {
        $page_title = 'تقرير - مخصص';
        $error      = '';
        $filters    = [
            'reportType' => post_string('report_type'),
            'fromDate'   => post_string('date_from'),
            'toDate'     => post_string('date_to'),
            'keyword'    => post_string('keyword'),
            'submitted'  => $_SERVER['REQUEST_METHOD'] === 'POST',
        ];

        try {
            $data = $this->service->getCustomReportData($filters);
        } catch (Exception $e) {
            $data  = ['rows' => [], 'columns' => [], 'resultCount' => 0, 'chartTitle' => '', 'chartSubtitle' => '', 'chartPill' => '', 'chartRows' => [], 'chartMaxValue' => 1, 'secondaryMetricLabel' => '', 'secondaryMetricValue' => null];
            $error = $e->getMessage();
        }

        View::render('reports/custom', array_merge(['page_title' => $page_title, 'error' => $error], $filters, $data));
    }
}
