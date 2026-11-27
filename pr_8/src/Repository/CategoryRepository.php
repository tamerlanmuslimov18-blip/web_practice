<?php

namespace App\Repository;

use App\Model\Category;

class CategoryRepository{
    private string $filePath;

    public function __construct(string $filePath){
        $this->filePath = $filePath;
    }

    public function findAll(): array{
        $json = file_get_contents($this->filePath);
        $rows = json_decode($json, true);

        if (!is_array($rows)) {
            return [];
        }

        $categories = [];
        foreach ($rows as $row) {
            $categories[] = new Category(
                (int) $row['id'],
                (string) $row['name']
            );
        }

        return $categories;
    }

    public function findById(int $id): ?Category{
        foreach ($this->findAll() as $category) {
            if ($category->id === $id) {
                return $category;
            }
        }

        return null;
    }
}