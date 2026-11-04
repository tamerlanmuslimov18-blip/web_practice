<?php

$name = "Тимофей";
$age = 19;

$username = '';
$department = '';
$experience = '';
$email = '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $experience = $_POST['experience'] ?? '';
    $email = trim($_POST['email'] ?? '');
    if ($username === '') {
        $errors['username'] = 'Введите ваше имя!';
    }
    if ($department === '') {
        $errors['department'] = 'Введите ваш отдел!';
    }
    if ($experience === '' or (int)$experience < 0) {
        $errors['experience'] = 'Опыт должен быть числом больше и больше или равен 0!';
    }
    if ($email === '' or !str_contains($email, '@')) {
        $errors['email'] = 'Введите корректный email!';
    }
    if (empty($errors)) {
        $success = true;
    }
}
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
if (!empty($success)) {
    echo "<p style='color: green;'>Данные приняты</p>";
}
?>

<form action="" method="POST">
    <div>
        <input type="text" name="username" placeholder="Введите ваше имя">
        <?php 
        if (isset($errors['username'])) {
            echo '<span style="color: red; font-size: 12px;">' . $errors['username'] . '</span>';
        }
        ?>
    </div>
    <div>
        <input type="text" name="department" placeholder="Введите ваш отдел">
        <?php 
        if (isset($errors['department'])) {
            echo '<span style="color: red; font-size: 12px;">' . $errors['department'] . '</span>';
        }
        ?>
    </div>
    <div>
        <input type="number" name="experience" placeholder="Введите ваш опыт">
        <?php 
        if (isset($errors['experience'])) {
            echo '<span style="color: red; font-size: 12px;">' . $errors['experience'] . '</span>';
        }
        ?>
    </div>
    <div>
        <input type="email" name="email" placeholder="Введите ваш email">
        <?php 
        if (isset($errors['email'])) {
            echo '<span style="color: red; font-size: 12px;">' . $errors['email'] . '</span>';
        }
        ?>
    </div>
    <button type="submit">Отправить</button>
</form>
