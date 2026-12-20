<?php
/**
 * Сохранение заказа: принимаем данные формы → Order → Eshop::saveOrder().
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('orderform.php'));
    exit;
}

$clean = static fn(string $value): string => trim(strip_tags($value));

$order = new Order();
$order->customer = $clean((string)($_POST['customer'] ?? ''));
$order->email    = $clean((string)($_POST['email'] ?? ''));
$order->phone    = $clean((string)($_POST['phone'] ?? ''));
$order->address  = $clean((string)($_POST['address'] ?? ''));
$order->items    = Eshop::getBasketItemsArray();

$errors = [];
if (mb_strlen($order->customer) < 2) {
    $errors[] = 'Укажите имя получателя.';
}
if (!filter_var($order->email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Укажите корректный e-mail.';
}
if (preg_match('/^[0-9+\-() ]{6,20}$/', $order->phone) !== 1) {
    $errors[] = 'Укажите телефон в формате +7 900 000-00-00.';
}
if (mb_strlen($order->address) < 5) {
    $errors[] = 'Укажите адрес доставки.';
}
if (!$order->items) {
    $errors[] = 'Корзина пуста.';
}

if (!$errors && Eshop::saveOrder($order)) {
    header('Location: ' . url('order_done.php?id=' . rawurlencode($order->id)));
    exit;
}

if (!$errors) {
    $errors[] = 'Не удалось сохранить заказ: ' . Eshop::$lastError;
}

$title = 'Заказ не оформлен';
include __DIR__ . '/templates/header.php';
?>
<h1>Заказ не оформлен</h1>
<ul class="errors">
    <?php foreach ($errors as $error): ?>
        <li><?= h($error) ?></li>
    <?php endforeach; ?>
</ul>
<p><a class="btn" href="<?= url('orderform.php') ?>">Вернуться к форме</a></p>
<?php include __DIR__ . '/templates/footer.php'; ?>
