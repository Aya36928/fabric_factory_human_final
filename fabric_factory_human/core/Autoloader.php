<?php

spl_autoload_register(function($className) {
    $file = $className . '.php';

    $dirs = [
        ROOT_PATH . '/app/Controllers',
        ROOT_PATH . '/app/Services',
        ROOT_PATH . '/app/Repositories',
        ROOT_PATH . '/app/Models',
        ROOT_PATH . '/core',
    ];

    foreach ($dirs as $dir) {
        if (is_file($dir . '/' . $file)) {
            require_once $dir . '/' . $file;
            return;
        }
    }
});
