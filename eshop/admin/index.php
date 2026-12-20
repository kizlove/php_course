<?php
/**
 * Панель администратора (главная страница админки).
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

$title = 'Панель администратора';
include __DIR__ . '/../templates/header.php';
?>
<h1>Панель администратора</h1>
<p>Вы вошли как <strong><?= h((string)$_SESSION['admin']) ?></strong>.</p>

<div class="menu">
    <a class="card" href="<?= url('admin/add_item_to_catalog.php') ?>">➕ Добавить товар в каталог</a>
    <a class="card" href="<?= url('admin/orders.php') ?>">📦 Заказы покупателей</a>
    <a class="card" href="<?= url('admin/add_user.php') ?>">👤 Добавить администратора</a>
    <a class="card" href="<?= url('logout.php') ?>">🚪 Выйти</a>
</div>
<?php include __DIR__ . '/../templates/footer.php'; ?>
