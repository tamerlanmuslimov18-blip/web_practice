<h1>Каталог товаров</h1>
<?php if (empty($items)): ?>
    <p>Товары пока не добавлены</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Цена</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?=(int)$item['id']?></td>
                        <td><?= htmlspecialchars($item['title'])?></td>
                        <td><?=(int)$item['price']?> руб.</td>
                    </tr>
                <?php endforeach;?>
            </tbody>
        </table>
<?php endif;?>