<?php

class UserController
{
    private $service;
    private $base;

    public function __construct()
    {
        global $conn;
        $this->service = new UserService($conn);
        $this->base    = PUBLIC_URL . '/users';
    }

    public function index()
    {
        checkRole('Administrator');
        $page_title = 'إدارة المستخدمين';
        $error   = '';
        $success = $this->getSuccessMsg($_GET['success'] ?? '');
        $users   = [];

        try {
            if (isset($_GET['delete'])) {
                $id = request_int($_GET, 'delete');
                if ($id <= 0) { $error = 'المعرف غير صالح.'; }
                else {
                    $this->service->delete($id);
                    header('Location: ' . $this->base . '/index.php?success=deleted');
                    exit();
                }
            }
            $users = $this->service->getAll();
        } catch (Exception $e) {
            $error = $e->getMessage();
        }

        View::render('users/index', compact('page_title', 'error', 'success', 'users'));
    }

    public function create()
    {
        checkRole('Administrator');
        $page_title  = 'إضافة مستخدم جديد';
        $error       = '';
        $formData    = ['name' => '', 'email' => '', 'password' => '', 'role' => ''];
        $headingTitle = 'إضافة مستخدم جديد';
        $headingIcon  = 'fas fa-user-plus';
        $submitLabel  = 'حفظ';
        $formAction   = $this->base . '/add.php';
        $backUrl      = $this->base . '/index.php';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'name'     => trim($_POST['name'] ?? ''),
                'email'    => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'role'     => trim($_POST['role'] ?? ''),
            ];
            $error = $this->service->validateCreate($formData);

            if ($error === '') {
                try {
                    $this->service->create($formData);
                    header('Location: ' . $this->base . '/index.php?success=created');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        View::render('users/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    public function edit()
    {
        checkRole('Administrator');
        $page_title = 'تعديل المستخدم';
        $error = '';
        $id    = request_int($_GET, 'id');

        if ($id <= 0) { header('Location: ' . $this->base . '/index.php'); exit(); }

        $user = $this->service->getById($id);
        if (!$user) { header('Location: ' . $this->base . '/index.php'); exit(); }

        $formData = [
            'name'     => $user['name'],
            'email'    => $user['email'],
            'password' => '',
            'role'     => $user['role'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $formData = [
                'name'     => trim($_POST['name'] ?? ''),
                'email'    => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'role'     => trim($_POST['role'] ?? ''),
            ];
            $error = $this->service->validateUpdate($id, $formData);

            if ($error === '') {
                try {
                    $this->service->update($id, $formData);
                    header('Location: ' . $this->base . '/index.php?success=updated');
                    exit();
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        $headingTitle = 'تعديل المستخدم';
        $headingIcon  = 'fas fa-user-edit';
        $submitLabel  = 'حفظ التغييرات';
        $formAction   = $this->base . '/edit.php?id=' . $id;
        $backUrl      = $this->base . '/index.php';

        View::render('users/form', compact('page_title', 'error', 'formData', 'headingTitle', 'headingIcon', 'submitLabel', 'formAction', 'backUrl'));
    }

    private function getSuccessMsg($key)
    {
        $msgs = ['created' => 'تمت إضافة المستخدم بنجاح.', 'updated' => 'تم تحديث المستخدم بنجاح.', 'deleted' => 'تم حذف المستخدم بنجاح.'];
        return $msgs[$key] ?? '';
    }
}
