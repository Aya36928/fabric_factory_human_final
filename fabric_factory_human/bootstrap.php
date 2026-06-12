<?php

define('ROOT_PATH', __DIR__);
define('APP_PATH', ROOT_PATH . '/app');
define('VIEWS_PATH', ROOT_PATH . '/views');

set_include_path(ROOT_PATH . PATH_SEPARATOR . get_include_path());

require_once ROOT_PATH . '/core/Autoloader.php';
require_once ROOT_PATH . '/core/config.php';
require_once ROOT_PATH . '/core/session.php';
require_once ROOT_PATH . '/core/db.php';
require_once APP_PATH . '/Helpers/app_helpers.php';
require_once APP_PATH . '/Helpers/auth_helpers.php';
require_once APP_PATH . '/Helpers/InventoryHelper.php';
