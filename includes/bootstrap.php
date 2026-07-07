<?php

session_start();

define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/Rest');

require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/includes/helpers.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        BASE_PATH . '/models/' . $class . '.php',
        BASE_PATH . '/controllers/' . $class . '.php',
        BASE_PATH . '/datastructures/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});
