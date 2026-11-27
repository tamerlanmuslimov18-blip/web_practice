<?php
declare(strict_types=1);
namespace App\Controller;

use App\Core\View;

class HomeController  {
    private function getPageData(): array{
        $filePath = __DIR__ ."/../../dataset/pages.json";
        if (!file_exists($filePath)) {
            throw new \RuntimeException('Файл pages.json не найден');
        }
        $json = file_get_contents($filePath);
        if ($json === false) {
            throw new \RuntimeException('Файл пустой');
        }
        $data = json_decode($json, true);
        if (!is_array($data)){
            return[];

        }else{
            return $data;
        }
        
    }
    public function index(): void{
        $pageData = $this->getPageData();
        View::render('home', ['title' => $pageData['store_name'] ?? 'Главная', 'storeName' => $pageData['store_name'] ?? 'Учебный магазин','tagline' => $pageData['tagline'] ?? '','benefits' => $pageData['benefits'] ?? []]);

    }
    public function about(): void{
        $pageData = $this->getPageData();
        View::render('about', ['title'=> 'О магазине','storeName' => $pageData['store_name'] ?? 'Учебный магазин','tagline' => $pageData['tagline'] ?? '']);
    }
}