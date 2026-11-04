<?php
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

<?php
$username = $_POST['username'] ?? '';
$department = $_POST['department'] ?? '';
$experience = $_POST['experience'] ?? '';
$email = $_POST['email'] ?? '';
?>

<form action="" method="POST">
    <div>
        <input type="text" name="username" placeholder="Введите ваше имя" value="<?= htmlspecialchars($username, ENT_QUOTES) ?>">
    </div>
    <br>
    <div>
        <input type="text" name="department" placeholder="Введите ваш отдел" value="<?= htmlspecialchars($department, ENT_QUOTES) ?>">
    </div>
    <br>
    <div>
        <input type="number" name="experience" placeholder="Введите ваш опыт" value="<?= htmlspecialchars($experience, ENT_QUOTES) ?>">
    </div>
    <br>
    <div>
        <input type="email" name="email" placeholder="Введите ваш email" value="<?= htmlspecialchars($email, ENT_QUOTES) ?>">
    </div>
    <br>
    <button type="submit">Отправить</button>
</form>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userText = trim($_POST['username']);
    $userExperience = $_POST['experience'];

    if ($userText !== '' && $userExperience >= 0) {
        echo "<p style='color: green;'>Привет, $userText! Я получил твои данные и твой опыт $userExperience.</p>";
    } else {
        echo "<p style='color: red;'>Ты ничего не ввел или у тебя отрицательный опыт!</p>";
    }
}
?>