<?php

defined('ROOT_PATH') || require_once dirname(__DIR__, 1) . '/bootstrap.php';

$controller = new MaintenanceController();
$controller->fixPasswords();
