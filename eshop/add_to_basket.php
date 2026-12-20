<?php
/**
 * Добавление товара в корзину: /add_to_basket.php?id=N
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0 && !Eshop::addItemToBasket($id, 1)) {
    // товара нет в каталоге — просто возвращаемся, ничего не добавляя
}

header('Location: ' . url('catalog.php'));
exit;
