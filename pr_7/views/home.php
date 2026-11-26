<h1><?= htmlspecialchars($storeName ?? 'Учебный магазин')?></h1>
<p><?= htmlspecialchars($tagline ?? '') ?></p>
<h2>Наши преимущества</h2>
<ul>
    <?php foreach ($benefits as $benefit): ?>
        <li><?= htmlspecialchars($benefit)?></li>
    <?php endforeach;?>
</ul>