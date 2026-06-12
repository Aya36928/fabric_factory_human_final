<?php
require_once dirname(__DIR__) . '/bootstrap.php';

if (isLoggedIn()) {
    header('Location: ' . PUBLIC_URL . '/dashboard.php');
} else {
    header('Location: ' . PUBLIC_URL . '/login.php');
}
exit();
