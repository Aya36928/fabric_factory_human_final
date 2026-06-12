<?php

class StockMovementController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new StockMovementService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function index()
    {
        $page_title = 'حركة المخزون';
        $error      = '';
        $success    = $this->getSuccessMsg($_GET['success'] ?? '');
        $movements  = [];

        try {
            $this->service->boot();

            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/stock_movements.php?success=deleted');
                    exit();
                }
            }

            $movements = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('stock_movements/index', compact('page_title', 'error', 'success', 'movements'));
    }

    public function create()
    {
        $page_title = 'إضافة حركة مخزون';
        $error      = '';
        $fabrics    = [];
        $formData   = ['fabric_id' => '', 'type' => '', 'quantity' => '', 'date' => date('Y-m-d\TH:i'), 'note' => ''];
        $backUrl    = $this->base . '/stock_movements.php';
        $formAction = $this->base . '/add_movement.php';

        try {
            $this->service->boot();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = [
                    'fabric_id' => (string)request_int($_POST, 'fabric_id'),
                    'type'      => trim($_POST['type'] ?? ''),
                    'quantity'  => (string)request_int($_POST, 'quantity'),
                    'date'      => $_POST['date'] ?? date('Y-m-d\TH:i'),
                    'note'      => trim($_POST['note'] ?? ''),
                ];

                $payload = [
                    'fabric_id' => (int)$formData['fabric_id'],
                    'type'      => $formData['type'],
                    'quantity'  => (int)$formData['quantity'],
                    'date'      => normalize_datetime_local($formData['date']),
                    'note'      => $formData['note'],
                ];

                $error = $this->service->validate($payload, (int)($_SESSION['user_id'] ?? 0));

                if ($error === '') {
                    $this->service->create($payload, (int)$_SESSION['user_id']);
                    header('Location: ' . $this->base . '/stock_movements.php?success=created');
                    exit();
                }
            }

            $fabrics = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('stock_movements/form', compact('page_title', 'error', 'formData', 'fabrics', 'backUrl', 'formAction'));
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة الحركة بنجاح.', 'deleted' => 'تم حذف الحركة بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
