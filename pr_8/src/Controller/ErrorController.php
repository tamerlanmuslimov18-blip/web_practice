<?php
declare(strict_types = 1);
namespace App\Controller;

use App\Core\View;

class ErrorController{
    public function notFound():void {
        View::render("404", ["title"=> "Страница не найдена"],404);
    }
}