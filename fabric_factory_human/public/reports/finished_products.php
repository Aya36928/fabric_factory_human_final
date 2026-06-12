<?php

defined('ROOT_PATH') || require_once dirname(__DIR__, 2) . '/bootstrap.php';

$controller = new ReportController();
$controller->finishedProducts();
