<?php
declare(strict_types=1);

spl_autoload_register(function ($class) {
    $path = str_replace('App\\', '', $class);

    $path = str_replace('\\', '/', $path);

    $file = __DIR__ . '/../src/' . $path . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;


try {
    $router = new Router(__DIR__ . '/../dataset/routes.csv');
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (\Throwable $e) {
    http_response_code(500);
    echo 'Ошибка сервера: ' . htmlspecialchars($e->getMessage());
}
