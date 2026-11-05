<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Практическая работа 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2>Менеджер заметок (Практика 6)</h2>
        <div>
            Пользователь в сессии: <strong><?= $displayName ?></strong>
        </div>
    </header>

    <div class="card">
        <h3>Список записей</h3>
        
        <?php if (empty($notes)): ?>
            <p>Список записей пуст или файл поврежден.</p>
            <p style="color: red;"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Статус</th>
                </tr>
                <?php foreach ($notes as $note): ?>
                    
                    <tr>
                        <td><?= htmlspecialchars($note->getId(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($note->getTitle(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <?php if ($note->getDone()): ?>
                                Выполнено
                            <?php else: ?>
                                Не выполнено
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

</body>
</html>