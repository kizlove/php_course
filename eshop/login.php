<?php
/**
 * Обработка входа: проверка логина и пароля → Eshop::logIn().
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('enter.php'));
    exit;
}

$login    = trim((string)($_POST['login'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($login === '' || $password === '') {
    $_SESSION['login_error'] = 'Заполните логин и пароль.';
    header('Location: ' . url('enter.php'));
    exit;
}

$user = new User($login, $password);

if (Eshop::userCheck($user)) {
    Eshop::logIn($user);
    header('Location: ' . url('admin/index.php'));
    exit;
}

$_SESSION['login_error'] = 'Неверный логин или пароль.';
header('Location: ' . url('enter.php'));
exit;
