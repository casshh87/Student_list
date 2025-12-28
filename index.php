<?php
require_once 'Controller.php';

$form = new Form();
$data = $form->listUsers();

$controller = new UsersController();
$data = $controller->index();

// "распаковываем" массив в переменные для View
extract($data);

// подключаем View
require __DIR__ . '/Views/list.php';

