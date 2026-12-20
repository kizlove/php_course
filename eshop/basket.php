<?php
/**
 * Корзина покупателя: показ, удаление товара, переход к оформлению.
 *
 * Показ корзины: Eshop::getItemsFromBasket() → итератор Book с количеством.
 * Удаление:      Eshop::removeItemFromBasket().
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

// Удаление товара из корзины: /basket.php?remove=N
if (isset($_GET['remove'])) {
    Eshop::removeItemFromBasket((int)$_GET['remove']);

    header('Location: ' . url('basket.php'));
    exit;
}

$title = 'Корзина';
$books = iterator_to_array(Eshop::getItemsFromBasket(), false);

$total = 0.0;
foreach ($books as $book) {
    $total += $book->price * $book->quantity;
}

include __DIR__ . '/templates/header.php';
?>
<h1>Корзина</h1>
<p class="muted">Номер корзины (order-id): <?= h(Basket::orderId()) ?></p>

<?php if (!$books): ?>
    <p>В корзине пока нет товаров. <a href="<?= url('catalog.php') ?>">Перейти в каталог</a></p>
<?php else: ?>
    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Автор</th>
            <th class="num">Цена</th>
            <th class="num">Кол-во</th>
            <th class="num">Сумма</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= (int)$book->id ?></td>
                <td><?= h($book->title) ?></td>
                <td><?= h($book->author) ?></td>
                <td class="num"><?= money($book->price) ?></td>
                <td class="num"><?= (int)$book->quantity ?></td>
                <td class="num"><?= money($book->price * $book->quantity) ?></td>
                <td>
                    <a class="btn btn-small btn-danger"
                       href="<?= url('basket.php?remove=' . $book->id) ?>">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
        <tr>
            <td colspan="5" class="num"><strong>Итого</strong></td>
            <td class="num"><strong><?= money($total) ?></strong></td>
            <td></td>
        </tr>
        </tfoot>
    </table>

    <p style="margin-top: 18px">
        <a class="btn" href="<?= url('orderform.php') ?>">Оформить заказ</a>
        <a class="btn btn-small" href="<?= url('catalog.php') ?>">Продолжить покупки</a>
    </p>
<?php endif; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
