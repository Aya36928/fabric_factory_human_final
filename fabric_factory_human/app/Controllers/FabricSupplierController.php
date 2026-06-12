<?php

class FabricSupplierController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new FabricSupplierService($conn);
        $this->base    = PUBLIC_URL . '/inventory';
    }

    public function index()
    {
        $page_title = 'ربط الموردين بالأقمشة';
        $error      = '';
        $success    = $this->getSuccessMsg($_GET['success'] ?? '');
        $formData   = ['supplier_id' => '', 'fabric_id' => ''];
        $suppliers  = [];
        $fabrics    = [];
        $links      = [];

        try {
            if (isset($_GET['delete_supplier'], $_GET['delete_fabric'])) {
                $sid = request_int($_GET, 'delete_supplier');
                $fid = request_int($_GET, 'delete_fabric');

                if ($sid <= 0 || $fid <= 0) {
                    $error = 'تعذر حذف الربط.';
                } else {
                    $this->service->delete($sid, $fid);
                    header('Location: ' . $this->base . '/fabric_suppliers.php?success=deleted');
                    exit();
                }
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $sid      = request_int($_POST, 'supplier_id');
                $fid      = request_int($_POST, 'fabric_id');
                $formData = ['supplier_id' => (string)$sid, 'fabric_id' => (string)$fid];
                $error    = $this->service->validate($sid, $fid);

                if ($error === '') {
                    $this->service->create($sid, $fid);
                    header('Location: ' . $this->base . '/fabric_suppliers.php?success=created');
                    exit();
                }
            }

            $suppliers = $this->service->getSuppliers();
            $fabrics   = $this->service->getFabrics();
            $links     = $this->service->getAllLinks();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('fabric_suppliers/index', compact('page_title', 'error', 'success', 'formData', 'suppliers', 'fabrics', 'links'));
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة الربط بنجاح.', 'deleted' => 'تم حذف الربط بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
