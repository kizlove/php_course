<?php
/**
 * Создание пользователя (администратора): User → Eshop::userAdd().
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('admin/add_user.php'));
    exit;
}

$login    = trim((string)($_POST['login'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$email    = trim((string)($_POST['email'] ?? ''));

$errors = [];
if (preg_match('/^[A-Za-z0-9_]{3,30}$/', $login) !== 1) {
    $errors[] = 'Логин: 3–30 символов, латиница, цифры, «_».';
}
if (mb_strlen($password) < 6) {
    $errors[] = 'Пароль: минимум 6 символов.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Укажите корректный e-mail.';
}

if (!$errors && Eshop::userGet(new User($login))->id !== 0) {
    $errors[] = 'Администратор с логином «' . $login . '» уже существует.';
}

if ($errors) {
    $_SESSION['errors'] = $errors;
    header('Location: ' . url('admin/add_user.php'));
    exit;
}

// Пароль храним в БД только в виде хеша
$user = new User($login, Eshop::createHash($password), $email);

if (Eshop::userAdd($user)) {
    $_SESSION['success'] = 'Администратор «' . $login . '» создан.';
    header('Location: ' . url('admin/add_user.php'));
    exit;
}

$_SESSION['errors'] = ['Не удалось создать администратора: ' . Eshop::$lastError];
header('Location: ' . url('admin/add_user.php'));
exit;
