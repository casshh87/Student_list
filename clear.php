<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Controller.php';

// Только для локальной разработки
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    http_response_code(403);
    exit('Доступ запрещён');
}

$form = new Form();
$form->logout();
