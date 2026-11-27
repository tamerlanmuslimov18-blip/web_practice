<?php

namespace App\Repository;

use App\Model\Product;

class ProductRepository
{
    private string $filePath;
    private CategoryRepository $categoryRepository;

    public function __construct(string $filePath, CategoryRepository $categoryRepository)
    {
        $this->filePath = $filePath;
        $this->categoryRepository = $categoryRepository;
    }

    // Возвращает список всех товаров из JSON (сразу с их категориями)
    public function findAll(): array
    {
        $json = file_get_contents($this->filePath);
        $rows = json_decode($json, true);

        if (!is_array($rows)) {
            return [];
        }

        $products = [];
        foreach ($rows as $row) {
            $categoryId = (int) $row['category_id'];
            $category = $this->categoryRepository->findById($categoryId);

            $products[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                (int) $row['price'],
                $categoryId,
                (int) $row['stock'],
                $category
            );
        }

        return $products;
    }

    // Ищем один товар по его id 
    public function findById(int $id): ?Product
    {
        $allProducts = $this->findAll();
        foreach ($allProducts as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }

        return null;
    }
}