<?php
/**
 * Каталог книг: Eshop::getItemsFromCatalog() → итератор объектов Book.
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

$title = 'Каталог книг';
$items = Eshop::getItemsFromCatalog();

include __DIR__ . '/templates/header.php';
?>
<h1>Каталог книг</h1>
<p class="muted">Выберите книги и добавьте их в корзину.</p>

<table class="table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Название</th>
        <th>Автор</th>
        <th>Год</th>
        <th class="num">Цена</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    <?php $hasItems = false; ?>
    <?php foreach ($items as $book): $hasItems = true; ?>
        <tr>
            <td><?= (int)$book->id ?></td>
            <td><?= h($book->title) ?></td>
            <td><?= h($book->author) ?></td>
            <td><?= (int)$book->pubyear ?></td>
            <td class="num"><?= money($book->price) ?></td>
            <td>
                <a class="btn btn-small" href="<?= url('add_to_basket.php?id=' . $book->id) ?>">В корзину</a>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$hasItems): ?>
        <tr><td colspan="6">Каталог пока пуст.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php include __DIR__ . '/templates/footer.php'; ?>
