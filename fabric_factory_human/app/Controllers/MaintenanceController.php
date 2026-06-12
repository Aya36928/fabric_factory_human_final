<?php

class MaintenanceController
{
    private $authService;

    public function __construct()
    {
        global $conn;
        $this->authService = new AuthService($conn);
    }

    public function fixPasswords()
    {
        checkRole('Administrator');
        $page_title = 'ترحيل كلمات المرور';
        $updated    = 0;
        $error      = '';

        try {
            $updated = $this->authService->migratePlainPasswords();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('maintenance/fix_passwords', compact('page_title', 'updated', 'error'));
    }
}
