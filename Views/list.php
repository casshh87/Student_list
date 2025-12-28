<?php

/** @var array $users */
/** @var int $page */
/** @var int $totalPages */
/** @var int $totalUsers */
/** @var string $sortBy */
/** @var string $sortOrder */
/** @var string $searchQuery */

function buildUrl($params = [])
{
    $currentParams = [
        'page' => $_GET['page'] ?? 1,
        'sort' => $_GET['sort'] ?? 'score',
        'order' => $_GET['order'] ?? 'DESC',
        'search' => $_GET['search'] ?? ''
    ];
    return '?' . http_build_query(array_merge($currentParams, $params));
}

function getSortUrl($field)
{
    $order = ($_GET['sort'] ?? '') === $field && ($_GET['order'] ?? '') === 'DESC'
        ? 'ASC' : 'DESC';

    return buildUrl([
        'page' => 1,
        'sort' => $field,
        'order' => $order
    ]);
}

function getPageUrl($page)
{
    return buildUrl(['page' => $page]);
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Список пользователей</title>
    <link rel="stylesheet" href="css/index.css">
    <style>

    </style>
</head>

<body>
    <div class="users-container">
        <h2>Список пользователей</h2>

        <div class="info-bar">
            <div style="display: flex; gap: 15px; align-items: center;">
                <a href="User.php" class="home-btn">Добавить пользователя</a>
                <a href="index.php" class="home-btn">Главная</a>
            </div>

            <div style="font-weight: bold;">
                Всего пользователей: <span style="color: #2196F3;"><?php echo $totalUsers; ?></span>
            </div>

            <form method="GET" class="search-form">
                <input type="text"
                    name="search"
                    class="search-input"
                    placeholder="Поиск по всем полям..."
                    value="<?php echo htmlspecialchars($searchQuery); ?>"
                    autocomplete="off">
                <input type="hidden" name="page" value="1">
                <?php if (isset($_GET['sort'])): ?>
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($_GET['sort']); ?>">
                <?php endif; ?>
                <?php if (isset($_GET['order'])): ?>
                    <input type="hidden" name="order" value="<?php echo htmlspecialchars($_GET['order']); ?>">
                <?php endif; ?>
                <button type="submit" class="search-button">Найти</button>
                <?php if (!empty($searchQuery)): ?>
                    <a href="users_list.php" class="clear-search">Сбросить</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if (!empty($searchQuery)): ?>
            <div class="search-info">
                <strong>Результаты поиска по запросу:</strong> "<?php echo htmlspecialchars($searchQuery); ?>"
                <br>
                Найдено пользователей: <?php echo count($users); ?> из <?php echo $totalUsers; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <p>Пользователей не найдено.</p>
            <?php if (!empty($searchQuery)): ?>
                <p>Попробуйте изменить поисковый запрос.</p>
            <?php endif; ?>
        <?php else: ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>
                            <a href="<?php echo getSortUrl('id'); ?>">
                                ID
                                <?php if ($sortBy == 'id'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('name'); ?>">
                                Имя
                                <?php if ($sortBy == 'name'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('surname'); ?>">
                                Фамилия
                                <?php if ($sortBy == 'surname'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('email'); ?>">
                                Email
                                <?php if ($sortBy == 'email'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('gender'); ?>">
                                Пол
                                <?php if ($sortBy == 'gender'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('group_number'); ?>">
                                Группа
                                <?php if ($sortBy == 'group_number'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('score'); ?>">
                                Баллы ЕГЭ
                                <?php if ($sortBy == 'score'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('birth_year'); ?>">
                                Год рождения
                                <?php if ($sortBy == 'birth_year'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                        <th>
                            <a href="<?php echo getSortUrl('local'); ?>">
                                Местность
                                <?php if ($sortBy == 'local'): ?>
                                    <span class="sort-indicator"><?php echo $sortOrder == 'ASC' ? '↑' : '↓'; ?></span>
                                <?php endif; ?>
                            </a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['surname']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <?php
                                if ($user['gender'] == 1) echo 'Мужской';
                                elseif ($user['gender'] == 2) echo 'Женский';
                                else echo 'Не указан';
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($user['group_number']); ?></td>
                            <td><?php echo htmlspecialchars($user['score']); ?></td>
                            <td><?php echo htmlspecialchars($user['birth_year']); ?></td>
                            <td><?php echo htmlspecialchars($user['local']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Пагинация -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="<?php echo getPageUrl(1); ?>">Первая</a>
                        <a href="<?php echo getPageUrl($page - 1); ?>">← Назад</a>
                    <?php endif; ?>

                    <?php
                    // Показываем номера страниц
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);

                    if ($startPage > 1): ?>
                        <span>...</span>
                    <?php endif;

                    for ($i = $startPage; $i <= $endPage; $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo getPageUrl($i); ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor;

                    if ($endPage < $totalPages): ?>
                        <span>...</span>
                    <?php endif; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="<?php echo getPageUrl($page + 1); ?>">Вперед →</a>
                        <a href="<?php echo getPageUrl($totalPages); ?>">Последняя</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <p>Страница <?php echo $page; ?> из <?php echo $totalPages; ?></p>
        <?php endif; ?>
    </div>
</body>

</html>