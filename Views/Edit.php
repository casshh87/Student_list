<?php
require_once 'Controller.php';

$form = new Form();

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>
    <link rel="stylesheet" href="css/index.css">
</head>

<body>

    <div class="container">
        <!-- Форма редактирования для авторизованного пользователя -->
        <h2>Редактировать мои данные</h2>

        <div class="user-info">
            <p>Вы вошли как: <strong><?= htmlspecialchars($currentUser['name']) ?></strong></p>
            <p>Ваш ящик: <strong><?= htmlspecialchars($currentUser['email']) ?></strong></p>
            <p>Ваш пароль: <strong><?= htmlspecialchars($currentUser['password']) ?></strong></p>
        </div>

        <form method="POST">
            <!-- Скрытое поле для указания действия -->
            <input type="hidden" name="action" value="update_user">

            <input type="text" name="name" placeholder="Имя"
                value="<?= htmlspecialchars($currentUser['name']) ?>" required>
            <input type="email" name="email" placeholder="Email"
                value="<?= htmlspecialchars($currentUser['email']) ?>" required>
            <button type="submit">Обновить данные</button>
        </form>
    </div>


</body>

</html>