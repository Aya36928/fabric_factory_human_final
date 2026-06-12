<?php

class FabricController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new FabricService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function index()
    {
        $page_title = 'إدارة الأقمشة والمخزون';
        $error   = '';
        $success = $this->getSuccessMsg($_GET['success'] ?? '');
        $fabrics = [];

        try {
            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) {
                    $error = 'المعرف غير صالح.';
                } else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/fabrics.php?success=deleted');
                    exit();
                }
            }
            $fabrics = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('fabrics/index', compact('page_title', 'error', 'success', 'fabrics'));
    }

    public function create()
    {
        $page_title  = 'إضافة قماش جديد';
        $error       = '';
        $formData    = $this->emptyForm();
        $headingTitle = 'إضافة قماش جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_fabric.php';
        $backUrl      = $this->base . '/fabrics.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readPost();
            $error    = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/fabrics.php?success=created');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('fabrics/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        $page_title = 'تعديل القماش';
        $error      = '';
        $id         = request_int($_GET, 'id');

        if ($id <= 0) {
            header('Location: ' . $this->base . '/fabrics.php');
            exit();
        }

        $fabric = $this->service->getById($id);
        if (!$fabric) {
            header('Location: ' . $this->base . '/fabrics.php');
            exit();
        }

        $formData = [
            'name'             => $fabric['name'],
            'type'             => $fabric['type'],
            'quantity'         => $fabric['quantity'],
            'unit_price'       => $fabric['unit_price'],
            'minimum_quantity' => $fabric['minimum_quantity'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readPost();
            $error    = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/fabrics.php?success=updated');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        $headingTitle = 'تعديل القماش';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit_fabric.php?id=' . $id;
        $backUrl      = $this->base . '/fabrics.php';

        View::render('fabrics/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function emptyForm()
    {
        return ['name' => '', 'type' => '', 'quantity' => '0', 'unit_price' => '', 'minimum_quantity' => '0'];
    }

    private function readPost()
    {
        return [
            'name'             => trim($_POST['name'] ?? ''),
            'type'             => trim($_POST['type'] ?? ''),
            'quantity'         => request_int($_POST, 'quantity'),
            'unit_price'       => (float)($_POST['unit_price'] ?? 0),
            'minimum_quantity' => request_int($_POST, 'minimum_quantity'),
        ];
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة القماش بنجاح.', 'updated' => 'تم تحديث القماش بنجاح.', 'deleted' => 'تم حذف القماش بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
