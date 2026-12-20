<?php
/**
 * Форма добавления товара в каталог.
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

$errors  = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['success']);

$title = 'Добавить товар в каталог';
include __DIR__ . '/../templates/header.php';
?>
<h1>Добавить товар в каталог</h1>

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

<form class="form" action="<?= url('admin/save_item_to_catalog.php') ?>" method="post">
    <label>Название
        <input type="text" name="title" required maxlength="120" placeholder="Чистый код">
    </label>
    <label>Автор
        <input type="text" name="author" required maxlength="80" placeholder="Роберт Мартин">
    </label>
    <label>Цена, ₽
        <input type="text" name="price" required maxlength="12" placeholder="1490.00">
    </label>
    <label>Год издания
        <input type="number" name="pubyear" required min="1000" max="2100" placeholder="2008">
    </label>
    <button class="btn" type="submit">Добавить в каталог</button>
    <a class="muted" href="<?= url('admin/index.php') ?>">← В панель</a>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>
