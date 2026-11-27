<h1><?= htmlspecialchars($product->name) ?></h1>

<div class="card" style="padding: 16px; border: 1px solid #ddd; border-radius: 8px; max-width: 480px;">
    <p><strong>Артикул (ID):</strong> <?= $product->id ?></p>
    <p><strong>Категория:</strong> <?= htmlspecialchars($product->category ? $product->category->name : 'Без категории') ?></p>
    <p><strong>Цена:</strong> <?= htmlspecialchars($product->getFormattedPrice()) ?></p>
    <p><strong>Наличие на складе:</strong> <?= $product->stock > 0 ?$product->stock . ' шт.' : 'Нет в наличии' ?></p>
</div>

<p style="margin-top: 20px;">
    <a href="/catalog">&larr; Вернуться в каталог</a>
</p>