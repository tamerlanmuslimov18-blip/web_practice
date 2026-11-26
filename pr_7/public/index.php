<?php declare(strict_types= 1);
require_once __DIR__ ."/../src/Core/View.php";
require_once __DIR__ ."/../src/Core/Router.php";
require_once __DIR__ ."/../src/Controller/HomeController.php";
require_once __DIR__ ."/../src/Controller/CatalogController.php";
require_once __DIR__ ."/../src/Controller/ErrorController.php";

use App\Core\Router;

try{
    $router =new Router(__DIR__. '/../dataset/routes.csv');
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
}catch (\Throwable $e){
    http_response_code(500);
    echo 'Ошибка сервера: ' . htmlspecialchars($e->getMessage());
}