<?php
/**
 * Страница входа для администратора.
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

if (Eshop::isAdmin()) {
    header('Location: ' . url('admin/index.php'));
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$title = 'Вход для администратора';
include __DIR__ . '/templates/header.php';
?>
<h1>Вход для администратора</h1>

<?php if ($error !== null): ?>
    <div class="alert error"><?= h((string)$error) ?></div>
<?php endif; ?>

<form class="form" action="<?= url('login.php') ?>" method="post">
    <label>Логин
        <input type="text" name="login" required maxlength="40" autofocus autocomplete="username">
    </label>
    <label>Пароль
        <input type="password" name="password" required maxlength="100" autocomplete="current-password">
    </label>
    <button class="btn" type="submit">Войти</button>
    <p class="muted">По умолчанию: <code>admin</code> / <code>admin123</code></p>
</form>
<?php include __DIR__ . '/templates/footer.php'; ?>
