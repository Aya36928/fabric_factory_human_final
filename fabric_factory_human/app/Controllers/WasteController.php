<?php

class WasteController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new WasteService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function index()
    {
        $page_title  = 'تتبع الهدر والفاقد';
        $error       = '';
        $success     = $this->getSuccessMsg($_GET['success'] ?? '');
        $wasteRecords = [];
        $statistics  = [];

        try {
            $this->service->boot();

            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/waste_tracking.php?success=deleted');
                    exit();
                }
            }

            $wasteRecords = $this->service->getAll();
            $statistics   = $this->service->getStatistics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('waste_tracking/index', compact('page_title', 'error', 'success', 'wasteRecords', 'statistics'));
    }

    public function create()
    {
        $page_title = 'تسجيل هدر جديد';
        $error      = '';
        $fabrics    = [];
        $formData   = ['fabric_id' => '', 'quantity' => '', 'reason' => '', 'date' => date('Y-m-d\TH:i')];
        $backUrl    = $this->base . '/waste_tracking.php';
        $formAction = $this->base . '/add_waste.php';

        try {
            $this->service->boot();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = [
                    'fabric_id' => (string)request_int($_POST, 'fabric_id'),
                    'quantity'  => (string)request_int($_POST, 'quantity'),
                    'reason'    => trim($_POST['reason'] ?? ''),
                    'date'      => $_POST['date'] ?? date('Y-m-d\TH:i'),
                ];

                $payload = [
                    'fabric_id' => (int)$formData['fabric_id'],
                    'quantity'  => (int)$formData['quantity'],
                    'reason'    => $formData['reason'],
                    'date'      => normalize_datetime_local($formData['date']),
                ];

                $error = $this->service->validate($payload, (int)($_SESSION['user_id'] ?? 0));

                if ($error === '') {
                    $this->service->create($payload, (int)$_SESSION['user_id']);
                    header('Location: ' . $this->base . '/waste_tracking.php?success=created');
                    exit();
                }
            }

            $fabrics = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('waste_tracking/form', compact('page_title', 'error', 'formData', 'fabrics', 'backUrl', 'formAction'));
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تم حفظ سجل الهدر بنجاح.', 'deleted' => 'تم حذف سجل الهدر بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
