<?php

require_once 'Model.php';

class Form
{

    public $user;

    public function formRequest()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            switch ($action) {
                case 'update_user':
                    $this->updateUser();
                    break;
                case 'create_user':
                    $this->createUser();
                    break;
                default:
                    $_SESSION['error'] = 'Неизвестное действие';
                    header("Location: " . $_SERVER['PHP_SELF']);
                    exit;
            }

            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    }

    public function createUser()
    {
        // Получаем данные из формы
        $name = trim($_POST['name']);
        $surname = trim($_POST['surname']);
        $email = trim($_POST['email']);
        $gender = $_POST['gender'] ?? '';
        $group_number = trim($_POST['group_number']);
        $score = (int)$_POST['score'];
        $birth_year = (int)$_POST['birth_year'];
        $local = trim($_POST['local']);

        // Валидация обязательных полей
        if (
            empty($name) || empty($surname) || empty($email) || empty($gender) ||
            empty($group_number) || empty($local)
        ) {
            $_SESSION['error'] = 'Все обязательные поля должны быть заполнены';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Ограничение длины имени и фамилии
        if (mb_strlen($name) > 200 || mb_strlen($surname) > 200) {
            $_SESSION['error'] = 'Имя и фамилия не должны превышать 200 символов';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Валидация email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Некорректный email';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Проверка существования email
        $userRepo = new UserRepository();
        if ($userRepo->emailExists($email)) {
            $_SESSION['error'] = 'Этот email уже используется';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Валидация года рождения
        $current_year = date('Y');
        if ($birth_year < 1900 || $birth_year > $current_year) {
            $_SESSION['error'] = 'Некорректный год рождения';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Валидация баллов ЕГЭ
        if ($score < 0 || $score > 400) {
            $_SESSION['error'] = 'Баллы ЕГЭ должны быть от 0 до 400';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }

        // Создание пароля (можно использовать email как основу)
        $password = password_hash($email, PASSWORD_BCRYPT);

        // Добавление пользователя в базу
        if ($userRepo->add($name, $email, $password, $surname, $gender, $group_number, $score, $birth_year, $local)) {
            // Сохраняем данные пользователя в куки
            setcookie('user_name', $name, time() + 365 * 24 * 60 * 60, '/');
            setcookie('user_surname', $surname, time() + 365 * 24 * 60 * 60, '/');
            setcookie('email', $email, time() + 365 * 24 * 60 * 60, '/');
            setcookie('password', $password, time() + 365 * 24 * 60 * 60, '/');
            setcookie('gender', $gender, time() + 365 * 24 * 60 * 60, '/');

            $_SESSION['messscore'] = 'Регистрация прошла успешно!';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        } else {
            $_SESSION['error'] = 'Ошибка при создании пользователя';
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;
        }
    }

    public function updateUser()
    {
        $password = $_COOKIE['password'];
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);

        if (!empty($name) && !empty($email)) {
            // Здесь логика обновления пользователя
            $userRepo = new UserRepository();

            // Если есть password текущего пользователя
            $userRepo->update($password, $name, $email);

            // Можно добавить сообщение об успехе
            $_SESSION['messscore'] = "Данные успешно обновлены!";
        }
    }

    public function listUsers()
    {
        $users = new UserRepository();

        // Получаем параметры из GET запроса
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sortBy = $_GET['sort'] ?? 'score';
        $sortOrder = $_GET['order'] ?? 'DESC';
        $searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

        $perPage = 50;

        // Если есть поисковый запрос, используем поиск
        if (!empty($searchQuery)) {
            $allUsers = $users->search($searchQuery, $page, $perPage, $sortBy, $sortOrder);
            $totalUsers = $users->getSearchCount($searchQuery);
        } else {
            // Иначе показываем всех пользователей
            $allUsers = $users->getAll($page, $perPage, $sortBy, $sortOrder);
            $totalUsers = $users->getTotalCount();
        }

        $totalPages = ceil($totalUsers / $perPage);

        return [
            'users' => $allUsers,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalUsers' => $totalUsers,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
            'searchQuery' => $searchQuery
        ];
    }


    public function getCurrentUser()
    {
        if (isset($_COOKIE['password'])) {
            return [
                'name' => $_COOKIE['user_name'],
                'email' => $_COOKIE['email'],
                'password' => $_COOKIE['password']
            ];
        }
    }

    public function logout()
    {
        // Удаляем все куки
        setcookie('user_name', '', time() - 3600, '/');
        setcookie('password', '', time() - 3600, '/');
        setcookie('email', '', time() - 3600, '/');
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}

class UsersController
{
    public function index()
    {
        $form = new Form();
        $data = $form->listUsers();

        // передаём данные во View
        return [
            'users'        => $data['users'],
            'page'         => $data['page'],
            'totalPages'   => $data['totalPages'],
            'totalUsers'   => $data['totalUsers'],
            'sortBy'       => $data['sortBy'],
            'sortOrder'    => $data['sortOrder'],
            'searchQuery'  => $data['searchQuery'],
        ];
    }
}
