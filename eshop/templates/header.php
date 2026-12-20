<?php
/**
 * Шапка страницы. Ожидает переменную $title.
 *
 * @var string $title
 */
$title = $title ?? 'Книжный магазин Eshop';

$cartCount = 0;
foreach (Basket::items() as $key => $value) {
    if ($key !== Basket::ORDER_ID_KEY) {
        $cartCount += (int)$value;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?></title>
    <link rel="stylesheet" href="<?= url('assets/style.css') ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= url('catalog.php') ?>">📚 Eshop</a>
        <nav class="nav">
            <a href="<?= url('catalog.php') ?>">Каталог</a>
            <a href="<?= url('basket.php') ?>">
                Корзина<?php if ($cartCount > 0): ?> <span class="badge"><?= $cartCount ?></span><?php endif; ?>
            </a>
            <?php if (Eshop::isAdmin()): ?>
                <a href="<?= url('admin/index.php') ?>">Админка</a>
                <a href="<?= url('logout.php') ?>">Выход (<?= h((string)$_SESSION['admin']) ?>)</a>
            <?php else: ?>
                <a href="<?= url('enter.php') ?>">Вход</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
