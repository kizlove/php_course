<?php
/**
 * Форма оформления заказа: данные покупателя → save_order.php.
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

$books = iterator_to_array(Eshop::getItemsFromBasket(), false);

$title = 'Оформление заказа';
include __DIR__ . '/templates/header.php';
?>
<h1>Оформление заказа</h1>

<?php if (!$books): ?>
    <p>Корзина пуста — оформлять нечего. <a href="<?= url('catalog.php') ?>">В каталог</a></p>
<?php else: ?>

    <form class="form" action="<?= url('save_order.php') ?>" method="post">
        <label>ФИО получателя
            <input type="text" name="customer" required maxlength="120" placeholder="Иван Иванов">
        </label>
        <label>E-mail
            <input type="email" name="email" required maxlength="120" placeholder="ivan@example.com">
        </label>
        <label>Телефон
            <input type="text" name="phone" required maxlength="32" placeholder="+7 900 000-00-00">
        </label>
        <label>Адрес доставки
            <textarea name="address" required rows="3" maxlength="255" placeholder="Город, улица, дом, квартира"></textarea>
        </label>
        <button class="btn" type="submit">Подтвердить заказ</button>
        <a class="muted" href="<?= url('basket.php') ?>">← Вернуться в корзину</a>
    </form>

<?php endif; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
