<?php
/**
 * Список заказов: Eshop::getOrders() → итератор объектов Order с позициями.
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

$title  = 'Заказы';
$orders = Eshop::getOrders();

include __DIR__ . '/../templates/header.php';
?>
<h1>Заказы покупателей</h1>
<p><a class="btn btn-small" href="<?= url('admin/index.php') ?>">← В панель</a></p>

<?php $found = 0; ?>
<?php foreach ($orders as $order): $found++; ?>
    <section class="order">
        <h2>Заказ № <?= h($order->id) ?></h2>
        <p class="muted">
            от <?= h($order->created) ?> ·
            <?= h($order->customer) ?> ·
            <a href="mailto:<?= h($order->email) ?>"><?= h($order->email) ?></a> ·
            <?= h($order->phone) ?><br>
            Адрес: <?= h($order->address) ?>
        </p>

        <table class="table">
            <thead>
            <tr>
                <th>Товар</th>
                <th>Автор</th>
                <th class="num">Цена</th>
                <th class="num">Кол-во</th>
                <th class="num">Сумма</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($order->items as $item): ?>
                <tr>
                    <td><?= h((string)($item['title'] ?? '')) ?></td>
                    <td><?= h((string)($item['author'] ?? '')) ?></td>
                    <td class="num"><?= money((float)($item['price'] ?? 0)) ?></td>
                    <td class="num"><?= (int)($item['quantity'] ?? 0) ?></td>
                    <td class="num"><?= money((float)($item['price'] ?? 0) * (int)($item['quantity'] ?? 0)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="4" class="num"><strong>Итого</strong></td>
                <td class="num"><strong><?= money($order->total()) ?></strong></td>
            </tr>
            </tfoot>
        </table>
    </section>
<?php endforeach; ?>

<?php if ($found === 0): ?>
    <p>Заказов пока нет.</p>
<?php endif; ?>
<?php include __DIR__ . '/../templates/footer.php'; ?>
