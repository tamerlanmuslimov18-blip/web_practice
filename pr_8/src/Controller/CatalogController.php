<?php

namespace App\Controller;

use App\Core\View;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;

class CatalogController
{
    private ProductRepository $productRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(ProductRepository $productRepository, CategoryRepository $categoryRepository)
    {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
    }

    public function index(): void
    {
        $products = $this->productRepository->findAll();
        $categories = $this->categoryRepository->findAll();

        $categoryId = isset($_GET['category']) && $_GET['category'] !== '' ? (int) $_GET['category'] : null;
        $sort = $_GET['sort'] ?? '';

        if ($categoryId !== null) {
            $filtered = [];
            foreach ($products as $product) {
                if ($product->categoryId === $categoryId) {
                    $filtered[] = $product;
                }
            }
            $products = $filtered;
        }

        if ($sort === 'price_asc') {
            usort($products, fn($a, $b) => $a->price <=> $b->price);
        } elseif ($sort === 'price_desc') {
            usort($products, fn($a, $b) => $b->price <=> $a->price);
        } elseif ($sort === 'name_asc') {
            usort($products, fn($a, $b) => strcmp($a->name, $b->name));
        }

        
        View::render('catalog', [
            'title' => 'Каталог товаров',
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $categoryId,
            'currentSort' => $sort,
        ]);
    }

    
    public function show(): void
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $product = $this->productRepository->findById($id);

       
        if ($product === null) {
            View::render('errors/404', [
                'title' => 'Товар не найден',
            ], 404);
            return;
        }

        View::render('product', [
            'title' => $product->name,
            'product' => $product,
        ]);
    }
}