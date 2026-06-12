<?php

class AuthController
{
    private $service;

    public function __construct()
    {
        global $conn;
        $this->service = new AuthService($conn);
    }

    public function login()
    {
        if (isLoggedIn()) {
            header('Location: ' . PUBLIC_URL . '/dashboard.php');
            exit();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            try {
                $result = $this->service->authenticate($email, $password);
                if ($result['success']) {
                    header('Location: ' . PUBLIC_URL . '/dashboard.php');
                    exit();
                }
                $error = $result['error'];
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $page_title = 'تسجيل الدخول';
        View::render('auth/login', compact('page_title', 'error'));
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header('Location: ' . PUBLIC_URL . '/login.php');
        exit();
    }
}
