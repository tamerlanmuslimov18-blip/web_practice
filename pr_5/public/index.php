<?php
require_once __DIR__ . '/../src/CatalogService.php';

$service = new CatalogService();
// Указываем путь к файлу
$jsonFile = __DIR__ . '/../dataset/products.json';
$CategoryJson = __DIR__ .'/../dataset/categories.json';
$products = $service->getProducts($jsonFile);
$categories=$service ->GetCategories($CategoryJson);

$categoriesMap = []; 
foreach ($categories as $cat) { 
    $categoriesMap[$cat->getCategoryId()] = $cat->getName(); 
    }
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог товаров</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f4f7f6; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #333; color: white; }
    </style>
</head>
<body>
    <h1>Каталог из Dataset</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Цена</th>
                <th>Категория</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td> <?= $product->getId() ?> </td>
                    <td> <?= $product->getName() ?> </td>
                    <td> <?= $product->getPrice() ?> руб.</td>
                    <td> 
                        <?php
                            $catId = $product->getCategoryId();
                            echo $categoriesMap[$catId] ?? 'Нет категории';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>