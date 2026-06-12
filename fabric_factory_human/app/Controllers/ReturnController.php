<?php

class ReturnController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new ReturnService($conn);
        $this->base    = PUBLIC_URL;
    }

    public function index()
    {
        $page_title = 'المرتجعات';
        $error      = '';
        $success    = '';
        $returns    = [];

        try {
            $this->service->boot();

            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/returns.php?success=deleted');
                    exit();
                }
            }

            $returns = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $msgs = ['created' => 'تمت إضافة المرتجع بنجاح.', 'updated' => 'تم تحديث المرتجع بنجاح.', 'deleted' => 'تم حذف المرتجع بنجاح.'];
        $success = $msgs[$_GET['success'] ?? ''] ?? '';

        $returnsBaseUrl = $this->base;
        View::render('returns/index', compact('page_title', 'error', 'success', 'returns', 'returnsBaseUrl'));
    }

    public function create()
    {
        $page_title   = 'إضافة مرتجع جديد';
        $error        = '';
        $fabrics      = [];
        $headingTitle = 'إضافة مرتجع جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_return.php';
        $formData     = ['fabric_id' => '', 'quantity' => '', 'reason' => '', 'date' => date('Y-m-d')];

        try {
            $this->service->boot();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = [
                    'fabric_id' => (string)request_int($_POST, 'fabric_id'),
                    'quantity'  => (string)request_int($_POST, 'quantity'),
                    'reason'    => trim($_POST['reason'] ?? ''),
                    'date'      => trim($_POST['date'] ?? date('Y-m-d')),
                ];

                $error = $this->service->validate($formData, (int)($_SESSION['user_id'] ?? 0));

                if ($error === '') {
                    $this->service->create($formData, (int)$_SESSION['user_id']);
                    header('Location: ' . $this->base . '/returns.php?success=created');
                    exit();
                }
            }

            $fabrics = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $returnsBaseUrl = $this->base;
        View::render('returns/form', compact('page_title', 'error', 'formAction', 'submitLabel', 'headingIcon', 'headingTitle', 'formData', 'fabrics', 'returnsBaseUrl'));
    }

    public function edit()
    {
        $page_title   = 'تعديل المرتجع';
        $error        = '';
        $fabrics      = [];
        $headingTitle = 'تعديل المرتجع';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $id           = request_int($_GET, 'id');
        $formAction   = $this->base . '/edit_return.php?id=' . $id;

        if ($id <= 0) { header('Location: ' . $this->base . '/returns.php'); exit(); }

        $formData = ['fabric_id' => '', 'quantity' => '', 'reason' => '', 'date' => date('Y-m-d')];

        try {
            $this->service->boot();

            $row = $this->service->getById($id);
            if (!$row) { header('Location: ' . $this->base . '/returns.php'); exit(); }

            $formData = [
                'fabric_id' => $row['fabric_id'] ?? '',
                'quantity'  => $row['quantity']  ?? '',
                'reason'    => $row['reason']    ?? '',
                'date'      => $row['date']      ?? date('Y-m-d'),
            ];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = [
                    'fabric_id' => (string)request_int($_POST, 'fabric_id'),
                    'quantity'  => (string)request_int($_POST, 'quantity'),
                    'reason'    => trim($_POST['reason'] ?? ''),
                    'date'      => trim($_POST['date'] ?? date('Y-m-d')),
                ];

                $userId = (int)($_SESSION['user_id'] ?? $row['user_id'] ?? 0);
                $error  = $this->service->validate($formData, $userId);

                if ($error === '') {
                    $this->service->update($id, $formData, $userId);
                    header('Location: ' . $this->base . '/returns.php?success=updated');
                    exit();
                }
            }

            $fabrics = $this->service->getFabrics();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $returnsBaseUrl = $this->base;
        View::render('returns/form', compact('page_title', 'error', 'formAction', 'submitLabel', 'headingIcon', 'headingTitle', 'formData', 'fabrics', 'returnsBaseUrl'));
    }
}
