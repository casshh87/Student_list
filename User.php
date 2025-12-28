<?php
session_start();

include 'Views/header.html';

require_once 'Controller.php';

$form = new Form();

$form->formRequest();
// Получаем данные текущего пользователя (если авторизован)

$currentUser = $form->getCurrentUser();

if ($currentUser) {
    include 'Views/Edit.php';
} else {
    include 'Views/Register.php';
}


?>
</body>

</html>