<?php
/**
 * Страница «Спасибо за заказ».
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

$orderId = (string)($_GET['id'] ?? '');

$title = 'Заказ принят';
include __DIR__ . '/templates/header.php';
?>
<h1>Спасибо! Заказ принят</h1>

<?php if ($orderId !== ''): ?>
    <p>Номер вашего заказа: <strong><?= h($orderId) ?></strong>.</p>
<?php endif; ?>

<p>Менеджер свяжется с вами по телефону или e-mail для подтверждения.</p>
<p><a class="btn" href="<?= url('catalog.php') ?>">Вернуться в каталог</a></p>
<?php include __DIR__ . '/templates/footer.php'; ?>
