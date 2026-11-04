<?php
require_once __DIR__ . '/Product.php';
require_once __DIR__ .'/Category.php';

class CatalogService {
    public function getProducts(string $jsonPath): array {
        $products = [];

        // Читаем JSON-файл
        if (file_exists($jsonPath)) {
            $jsonData = file_get_contents($jsonPath);
            $data = json_decode($jsonData, true);
            
            foreach ($data as $item) {
                $isActive=$item["active"] ?? true;
                if($isActive === false){
                    continue;
                }
                $products[] = new Product(
                    $item['id'] ?? 0,
                    $item['name'] ?? 'Без названия',
                    $item['price'] ?? 0.0,
                    $item['category_id'] ?? 0,
                    $isActive
                );
            }
        }

        return $products;
    }
    public function  getCategories(string $jsonPath): array {
        $categories = [];
        if (file_exists($jsonPath)) {
            $jsonData = file_get_contents($jsonPath);
            $data = json_decode($jsonData, true);
            foreach ($data as $category) {
                $categories[] = new Category(
                    $category['id'] ?? 0,
                    $category ['name'] ?? "",
            );
            }
        }
        return $categories;
    }
}