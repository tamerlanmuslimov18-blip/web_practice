<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title> <?= htmlspecialchars($title ?? 'Интернет-магазин') ?></title>
        <link rel= "stylesheet" href="/style.css">
    </head>
    <body>
        <header>
            <nav>
                <a href="/">Главная</a>
                <a href="/catalog">Каталог</a>
                <a href="/about">О магазине</a>
            </nav>
        </header>  
        
        <main>
            <?= $content ?? '' ?>
        </main>
        <footer>
            Учебный интернет-магазин
        </footer>
    </body>
</html>