<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    public function __construct(string $routesCsvPath)
    {

        if (!file_exists($routesCsvPath)) {
            throw new \Exception("Файл не найден");
        }
        $handle = fopen($routesCsvPath, "r");
        if ($handle === false) {
            throw new \RuntimeException("Не удалось открыть файл маршрутов");
        }
        fgetcsv($handle, null, ';', '"', '');

        while (($row = fgetcsv($handle, null, ';', '"', '')) !== false) {
            if (count($row) < 4) {
                continue;
            }
            $method = strtoupper(trim($row[0]));
            $path = trim($row[1]);
            $controller = trim($row[2]);
            $action = trim($row[3]);

            $this->routes[$method][$path] = ['controller' => $controller, 'action' => $action];
        }
        fclose($handle);

    }
    public function dispatch(string $requestMethod, string $requestUri): void
    {
        $method = strtoupper($requestMethod);
        $path = parse_url($requestUri, PHP_URL_PATH) ?: "/";

        if ($path !== "/") {
            $path = rtrim($path, "/");
        }
        $route = $this->routes[$method][$path] ?? ['controller' => "ErrorController", 'action' => "notFound"];
        $controllerClass = 'App\\Controller\\' . $route['controller'];
        $action = $route['action'];
        if (!class_exists($controllerClass) || !method_exists($controllerClass, $action)) {
            throw new \RuntimeException("Не найден класс [{$controllerClass}] или метод [{$action}]");
        }
        if ($controllerClass === 'App\\Controller\\CatalogController') {
            $categoryRepo = new \App\Repository\CategoryRepository(__DIR__ . '/../../dataset/categories.json');
            $productRepo = new \App\Repository\ProductRepository(__DIR__ . '/../../dataset/products.json', $categoryRepo);
            $controller = new $controllerClass($productRepo, $categoryRepo);
        } else {
            $controller = new $controllerClass();
        }
        $controller->$action();
    }

}