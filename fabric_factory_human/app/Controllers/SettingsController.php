<?php

class SettingsController
{
    private $service;

    public function __construct()
    {
        global $conn;
        $this->service = new SettingsService($conn);
    }

    public function index()
    {
        checkRole('Administrator');
        $page_title = 'إعدادات النظام';
        $error      = '';
        $success    = '';
        $settings   = [];
        $systemInfo = [
            'version'               => APP_VERSION,
            'installed_at'          => date('Y-m-d'),
            'users_count'           => 0,
            'fabrics_count'         => 0,
            'suppliers_count'       => 0,
            'production_lines_count'=> 0,
        ];

        try {
            $settings = $this->service->getSettings();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $settings = [
                    'factory_name'    => post_string('factory_name'),
                    'factory_email'   => post_string('factory_email'),
                    'factory_phone'   => post_string('factory_phone'),
                    'factory_address' => post_string('factory_address'),
                ];
                $error = $this->service->validate($settings);

                if ($error === '') {
                    if ($this->service->save($settings)) {
                        $success = 'تم حفظ الإعدادات بنجاح';
                    } else {
                        $error = 'حدث خطأ أثناء حفظ الإعدادات';
                    }
                }
            }

            $systemInfo = $this->service->getSystemInfo();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('settings/index', compact('page_title', 'error', 'success', 'settings', 'systemInfo'));
    }
}
