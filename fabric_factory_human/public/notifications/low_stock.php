<?php
require_once dirname(__DIR__, 2) . '/bootstrap.php';
header('Location: ' . PUBLIC_URL . '/inventory/low_stock.php');
exit();
