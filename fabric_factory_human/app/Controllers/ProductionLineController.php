<?php

class ProductionLineController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new ProductionLineService($conn);
        $this->base    = PUBLIC_URL . '/production';
    }

    public function index()
    {
        $page_title = 'خطوط الإنتاج';
        $error      = '';
        $success    = $this->getSuccessMsg($_GET['success'] ?? '');
        $lines      = [];

        try {
            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/production_lines.php?success=deleted');
                    exit();
                }
            }
            $lines = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('production_lines/index', compact('page_title', 'error', 'success', 'lines'));
    }

    public function create()
    {
        $page_title   = 'إضافة خط إنتاج جديد';
        $error        = '';
        $formData     = ['name' => '', 'capacity' => '', 'status' => 'Active'];
        $headingTitle = 'إضافة خط إنتاج جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_production_line.php';
        $backUrl      = $this->base . '/production_lines.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'name'     => trim($_POST['name'] ?? ''),
                'capacity' => request_int($_POST, 'capacity'),
                'status'   => trim($_POST['status'] ?? 'Active'),
            ];
            $error = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/production_lines.php?success=created');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('production_lines/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        $page_title = 'تعديل خط الإنتاج';
        $error      = '';
        $id         = request_int($_GET, 'id');

        if ($id <= 0) { header('Location: ' . $this->base . '/production_lines.php'); exit(); }

        $line = $this->service->getById($id);
        if (!$line) { header('Location: ' . $this->base . '/production_lines.php'); exit(); }

        $formData = ['name' => $line['name'], 'capacity' => $line['capacity'], 'status' => $line['status']];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'name'     => trim($_POST['name'] ?? ''),
                'capacity' => request_int($_POST, 'capacity'),
                'status'   => trim($_POST['status'] ?? 'Active'),
            ];
            $error = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/production_lines.php?success=updated');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        $headingTitle = 'تعديل خط الإنتاج';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit_production_line.php?id=' . $id;
        $backUrl      = $this->base . '/production_lines.php';

        View::render('production_lines/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة خط الإنتاج بنجاح.', 'updated' => 'تم تحديث خط الإنتاج بنجاح.', 'deleted' => 'تم حذف خط الإنتاج بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
