<?php

class ProductionOrderController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new ProductionOrderService($conn);
        $this->base    = PUBLIC_URL;
    }

    public function index()
    {
        $page_title = 'أوامر الإنتاج';
        $error      = '';
        $success    = $this->getSuccessMsg($_GET['success'] ?? '');
        $orders     = [];

        try {
            $this->service->boot();

            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/production_orders.php?success=deleted');
                    exit();
                }
            }

            $orders = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('production_orders/index', compact('page_title', 'error', 'success', 'orders'));
    }

    public function create()
    {
        $page_title      = 'إضافة أمر إنتاج جديد';
        $error           = '';
        $formData        = $this->emptyForm();
        $productionLines = [];
        $fabrics         = [];

        try {
            $this->service->boot();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = $this->readPost();
                $error    = $this->service->validate($formData);

                if ($error === '') {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/production_orders.php?success=created');
                    exit();
                }
            }

            $productionLines = $this->service->getProductionLines();
            $fabrics         = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $headingTitle = 'إضافة أمر إنتاج جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_production_order.php';
        $backUrl      = $this->base . '/production_orders.php';

        View::render('production_orders/create', compact('page_title', 'error', 'formData', 'productionLines', 'fabrics', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        $page_title      = 'تعديل أمر الإنتاج';
        $error           = '';
        $productionLines = [];
        $fabrics         = [];
        $id              = request_int($_GET, 'id');

        if ($id <= 0) { header('Location: ' . $this->base . '/production_orders.php'); exit(); }

        $formData = $this->emptyForm();

        try {
            $this->service->boot();
            $order = $this->service->getById($id);

            if (!$order) { header('Location: ' . $this->base . '/production_orders.php'); exit(); }

            $formData = [
                'line_id'    => $order['line_id'],
                'fabric_id'  => $order['fabric_id'],
                'quantity'   => $order['quantity'],
                'start_date' => $order['start_date'] ?? '',
                'end_date'   => $order['end_date']   ?? '',
                'status'     => $order['status']     ?? 'pending',
            ];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = $this->readPost();
                $error    = $this->service->validate($formData);

                if ($error === '') {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/production_orders.php?success=updated');
                    exit();
                }
            }

            $productionLines = $this->service->getProductionLines();
            $fabrics         = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $headingTitle = 'تعديل أمر الإنتاج';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit_production_order.php?id=' . $id;
        $backUrl      = $this->base . '/production_orders.php';

        View::render('production_orders/edit', compact('page_title', 'error', 'formData', 'productionLines', 'fabrics', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function emptyForm()
    {
        return ['line_id' => '', 'fabric_id' => '', 'quantity' => '', 'start_date' => '', 'end_date' => '', 'status' => 'pending'];
    }

    private function readPost()
    {
        return [
            'line_id'    => request_int($_POST, 'line_id'),
            'fabric_id'  => request_int($_POST, 'fabric_id'),
            'quantity'   => request_int($_POST, 'quantity'),
            'start_date' => normalize_datetime_local($_POST['start_date'] ?? ''),
            'end_date'   => normalize_datetime_local($_POST['end_date']   ?? ''),
            'status'     => trim($_POST['status'] ?? 'pending'),
        ];
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة أمر الإنتاج بنجاح.', 'updated' => 'تم تحديث أمر الإنتاج بنجاح.', 'deleted' => 'تم حذف أمر الإنتاج بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
