<?php

declare(strict_types=1);

namespace App\Core;

class View{
    public static function render(string $view, array $data = [], int $status = 200): void{
        $viewPath = __DIR__ ."/../../views/" . $view . ".php";
        http_response_code($status);
        extract($data, EXTR_SKIP);
        if(!file_exists($viewPath)){
            throw new \RuntimeException("Шаблон не найден: " . $view);

        }
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        require __DIR__ . "/../../views/layout.php";
    }

}