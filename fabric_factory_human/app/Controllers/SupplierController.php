<?php

class SupplierController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new SupplierService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function index()
    {
        $page_title = 'إدارة الموردين';
        $error     = '';
        $success   = $this->getSuccessMsg($_GET['success'] ?? '');
        $suppliers = [];

        try {
            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) {
                    $error = 'المعرف غير صالح.';
                } else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/suppliers.php?success=deleted');
                    exit();
                }
            }
            $suppliers = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('suppliers/index', compact('page_title', 'error', 'success', 'suppliers'));
    }

    public function create()
    {
        $page_title  = 'إضافة مورد جديد';
        $error       = '';
        $formData    = $this->emptyForm();
        $headingTitle = 'إضافة مورد جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_supplier.php';
        $backUrl      = $this->base . '/suppliers.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readPost();
            $error    = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/suppliers.php?success=created');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('suppliers/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        $page_title = 'تعديل المورد';
        $error      = '';
        $id         = request_int($_GET, 'id');

        if ($id <= 0) { header('Location: ' . $this->base . '/suppliers.php'); exit(); }

        $supplier = $this->service->getById($id);
        if (!$supplier) { header('Location: ' . $this->base . '/suppliers.php'); exit(); }

        $formData = [
            'name'          => $supplier['name'],
            'contact'       => $supplier['contact'],
            'address'       => $supplier['address'],
            'business_type' => $supplier['business_type'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = $this->readPost();
            $error    = $this->service->validate($formData);

            if ($error === '') {
                try {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/suppliers.php?success=updated');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        $headingTitle = 'تعديل المورد';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit_supplier.php?id=' . $id;
        $backUrl      = $this->base . '/suppliers.php';

        View::render('suppliers/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function emptyForm()
    {
        return ['name' => '', 'contact' => '', 'address' => '', 'business_type' => ''];
    }

    private function readPost()
    {
        return [
            'name'          => trim($_POST['name'] ?? ''),
            'contact'       => trim($_POST['contact'] ?? ''),
            'address'       => trim($_POST['address'] ?? ''),
            'business_type' => trim($_POST['business_type'] ?? ''),
        ];
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة المورد بنجاح.', 'updated' => 'تم تحديث المورد بنجاح.', 'deleted' => 'تم حذف المورد بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
