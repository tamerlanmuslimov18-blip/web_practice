<?php
// Это комментарий. Создаем простую переменную с именем
$name = "Тимофей";
$age = 19;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой первый PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Привет, мир!</h1>
    <p>Меня зовут: <strong><?= $name ?></strong></p>
    <p>Мне лет: <?= $age ?></p>
</body>
</html>
<hr>
<h2>Форма обратной связи</h2>

<form action="" method="POST">
    <div><input type="text" name="username" placeholder="Введите ваше имя"></div>
    <div><input type="text" name="department" placeholder="Введите ваш отдел"></div>
    <div><input type="number" name="experience" placeholder="Введите ваш опыт"></div>
    <div><input type="email" name="email" placeholder="Введите ваш email"></div>
    <button type="submit">Отправить</button>
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userText = $_POST['username']; // можно использовать ?? ''
    $userExperience = $_POST['experience'];
    if ($userText !== '' and $userExperience >= 0) {
        echo "<p style='color: green;'>Привет, $userText! Я получил твои данные и твой опыт $userExperience.</p>";
    } else {
        echo "<p style='color: red;'>Ты ничего не ввел или у тебя отрицательный опыт!</p>";
    }
}
?>
