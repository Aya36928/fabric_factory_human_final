<?php

class FinishedProductController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new FinishedProductService($conn);
        $this->base    = PUBLIC_URL . '/production';
    }

    public function index()
    {
        $page_title = 'المنتجات النهائية';
        $error      = '';
        $success    = $this->getSuccessMsg($_GET['success'] ?? '');
        $products   = [];

        try {
            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/finished_products.php?success=deleted');
                    exit();
                }
            }
            $products = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('finished_products/index', compact('page_title', 'error', 'success', 'products'));
    }

    public function create()
    {
        $page_title   = 'إضافة منتج نهائي جديد';
        $error        = '';
        $orders       = [];
        $formData     = ['name' => '', 'quantity' => '', 'order_id' => '', 'production_date' => date('Y-m-d')];
        $headingTitle = 'إضافة منتج نهائي جديد';
        $headingIcon  = 'fas fa-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add_finished_product.php';
        $backUrl      = $this->base . '/finished_products.php';

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = $this->readPost();
                $error    = $this->service->validate($formData);

                if ($error === '') {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/finished_products.php?success=created');
                    exit();
                }
            }
            $orders = $this->service->getProductionOrders();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('finished_products/create', compact('page_title', 'error', 'formData', 'orders', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        $page_title = 'تعديل المنتج النهائي';
        $error      = '';
        $orders     = [];
        $id         = request_int($_GET, 'id');

        if ($id <= 0) { header('Location: ' . $this->base . '/finished_products.php'); exit(); }

        $formData = ['name' => '', 'quantity' => '', 'order_id' => '', 'production_date' => date('Y-m-d')];

        try {
            $product = $this->service->getById($id);
            if (!$product) { header('Location: ' . $this->base . '/finished_products.php'); exit(); }

            $formData = [
                'name'            => $product['name'],
                'quantity'        => $product['quantity'],
                'order_id'        => $product['order_id'],
                'production_date' => $product['production_date'],
            ];

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $formData = $this->readPost();
                $error    = $this->service->validate($formData);

                if ($error === '') {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/finished_products.php?success=updated');
                    exit();
                }
            }

            $orders = $this->service->getProductionOrders();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        $headingTitle = 'تعديل المنتج النهائي';
        $headingIcon  = 'fas fa-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit_finished_product.php?id=' . $id;
        $backUrl      = $this->base . '/finished_products.php';

        View::render('finished_products/edit', compact('page_title', 'error', 'formData', 'orders', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function readPost()
    {
        return [
            'name'            => trim($_POST['name'] ?? ''),
            'quantity'        => request_int($_POST, 'quantity'),
            'order_id'        => request_int($_POST, 'order_id'),
            'production_date' => trim($_POST['production_date'] ?? date('Y-m-d')),
        ];
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة المنتج النهائي بنجاح.', 'updated' => 'تم تحديث المنتج النهائي بنجاح.', 'deleted' => 'تم حذف المنتج النهائي بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
