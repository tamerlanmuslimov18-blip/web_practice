<?php
declare(strict_types=1);
namespace App\Controller;

use App\Core\View;


class CatalogController {
    public function index(): void {
        $items = [['id'=>1,'title' => 'Мороженое','price'=> 200],['id'=>2,'title' => 'Молоко','price'=> 150],['id'=>3,'title' => 'Хлеб','price'=> 50]];
        View::render('catalog', ['title'=> 'Каталог товаров','items'=>$items]);

    }
}