<h1><?= htmlspecialchars($title ?? 'Каталог товаров') ?></h1>

<!-- Форма фильтрации по категории и сортировки (передаёт параметры в URL через GET) -->
<form method="get" action="/catalog" style="margin-bottom: 20px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
    <label>
        Категория:
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as$category): ?>
                <option value="<?= $category->id ?>" <?= ($currentCategory ===$category->id) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Сортировка:
        <select name="sort">
            <option value="" <?= ($currentSort === '') ? 'selected' : '' ?>>По умолчанию</option>
            <option value="price_asc" <?= ($currentSort === 'price_asc') ? 'selected' : '' ?>>Цена: по возрастанию</option>
            <option value="price_desc" <?= ($currentSort === 'price_desc') ? 'selected' : '' ?>>Цена: по убыванию</option>
            <option value="name_asc" <?= ($currentSort === 'name_asc') ? 'selected' : '' ?>>По названию (А–Я)</option>
        </select>
    </label>

    <button type="submit">Применить</button>
    <a href="/catalog">Сбросить</a>
</form>

<!-- Вывод списка товаров или пустого состояния -->
<?php if (empty($products)): ?>
    <p>Товары по выбранным параметрам не найдены.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>В наличии</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as$product): ?>
                <tr>
                    <td><?= $product->id ?></td>
                    <td>
                        <a href="/product?id=<?= $product->id ?>">
                            <?= htmlspecialchars($product->name) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($product->category ? $product->category->name : 'Без категории') ?></td>
                    <td><?= htmlspecialchars($product->getFormattedPrice()) ?></td>
                    <td><?= $product->stock > 0 ?$product->stock . ' шт.' : 'Нет в наличии' ?></td>
                    <td><a href="/product?id=<?= $product->id ?>">Подробнее</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>