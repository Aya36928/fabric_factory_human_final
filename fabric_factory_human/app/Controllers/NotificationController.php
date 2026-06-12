<?php

class NotificationController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new NotificationService($conn);
        $this->base    = PUBLIC_URL . '/notifications';
    }

    public function index()
    {
        $page_title    = 'التنبيهات';
        $error         = '';
        $notifications = [];
        $summary       = ['low_stock' => 0, 'line_stopped' => 0, 'high_waste' => 0];

        try {
            $this->service->boot();

            if (isset($_GET['mark_read'])) {
                $id = request_int($_GET, 'mark_read');
                if ($id > 0) {
                    $this->service->markAsRead($id);
                    header('Location: ' . $this->base . '/index.php');
                    exit();
                }
            }

            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id > 0) {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/index.php');
                    exit();
                }
            }

            $notifications = $this->service->getAll();
            $summary       = $this->service->getSummary();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('notifications/index', compact('page_title', 'error', 'notifications', 'summary'));
    }
}
