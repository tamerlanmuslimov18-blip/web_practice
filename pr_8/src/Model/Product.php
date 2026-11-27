<?php

namespace App\Model;

class Product {
    public int $id;
    public string $name;
    public int $price;
    public int $categoryId;
    public int $stock;
    public ?Category $category;

    public function __construct(int $id, string $name, int $price, int $categoryId, int $stock, ?Category $category = null) {
        $this->id = $id;  
        $this->name = $name;
        $this->price = $price;
        $this->categoryId = $categoryId;
        $this->stock = $stock;
        $this->category = $category;
    }
    public function getFormattedPrice(){
        return number_format($this->price,0,"."," ");
    }
    

}