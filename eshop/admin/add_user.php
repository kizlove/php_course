<?php
/**
 * Форма добавления администратора.
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['success']);

$title = 'Добавить администратора';
include __DIR__ . '/../templates/header.php';
?>
<h1>Добавить администратора</h1>

<?php if ($success !== null): ?>
    <div class="alert ok"><?= h((string)$success) ?></div>
<?php endif; ?>

<?php if ($errors): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= h((string)$error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form class="form" action="<?= url('admin/save_user.php') ?>" method="post">
    <label>Логин
        <input type="text" name="login" required maxlength="30" placeholder="manager">
    </label>
    <label>Пароль
        <input type="password" name="password" required minlength="6" placeholder="не короче 6 символов">
    </label>
    <label>E-mail
        <input type="email" name="email" required maxlength="120" placeholder="manager@example.com">
    </label>
    <button class="btn" type="submit">Создать пользователя</button>
    <a class="muted" href="<?= url('admin/index.php') ?>">← В панель</a>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>
