<?php

function isLoggedIn()
{
    return isset($_SESSION['user_id'], $_SESSION['user_name']);
}

// pass a role name or array of roles; admin always passes
function checkRole($role)
{
    if (!isLoggedIn()) {
        header('Location: ' . PUBLIC_URL . '/login.php');
        exit();
    }

    $allowed = is_array($role) ? $role : [$role];
    $allowed[] = 'Administrator';

    if (!in_array($_SESSION['user_role'] ?? '', $allowed, true)) {
        header('Location: ' . PUBLIC_URL . '/dashboard.php');
        exit();
    }
}

function translate_status($status)
{
    $map = [
        'Active'      => 'نشط',
        'Stopped'     => 'متوقف',
        'Maintenance' => 'صيانة',
        'IN'          => 'إدخال',
        'OUT'         => 'إخراج',
        'WASTE'       => 'هدر',
        'pending'     => 'قيد الانتظار',
        'in_progress' => 'جارٍ التنفيذ',
        'completed'   => 'مكتمل',
        'cancelled'   => 'ملغى',
    ];
    return $map[$status] ?? $status;
}

// redirect guests to login except on login/index pages
$currentPath = str_replace('\\', '/', $_SERVER['PHP_SELF'] ?? '');
$guestPages = [
    PUBLIC_URL . '/login.php',
    PUBLIC_URL . '/index.php',
];

if (!isLoggedIn() && !in_array($currentPath, $guestPages, true)) {
    header('Location: ' . PUBLIC_URL . '/login.php');
    exit();
}
