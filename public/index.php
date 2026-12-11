<?php

session_start();

if (php_sapi_name() === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/core/Helpers.php';

spl_autoload_register(function (string $class) {
    foreach (['core', 'models', 'controllers'] as $dir) {
        $path = __DIR__ . "/../app/{$dir}/{$class}.php";
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$router = new Router();
require_once __DIR__ . '/../routes/web.php';
require_once __DIR__ . '/../routes/master.php';
require_once __DIR__ . '/../routes/krs.php';
require_once __DIR__ . '/../routes/statistik.php';

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
