<?php
/**
 * Сохранение товара: принять и очистить данные формы → объект Book →
 * Eshop::addItemToCatalog() → переадресация обратно на форму.
 */
declare(strict_types=1);

define('ES_ADMIN', true);
require __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('admin/add_item_to_catalog.php'));
    exit;
}

// 1. Принять данные из веб-формы и очистить их
$title   = trim(strip_tags((string)($_POST['title'] ?? '')));
$author  = trim(strip_tags((string)($_POST['author'] ?? '')));
$price   = (float)str_replace([' ', ','], ['', '.'], trim((string)($_POST['price'] ?? '')));
$pubyear = (int)($_POST['pubyear'] ?? 0);

// 2. Проверить
$errors = [];
if ($title === '') {
    $errors[] = 'Не указано название книги.';
}
if ($author === '') {
    $errors[] = 'Не указан автор.';
}
if ($price <= 0) {
    $errors[] = 'Цена должна быть больше нуля.';
}
if ($pubyear < 1000 || $pubyear > (int)date('Y') + 1) {
    $errors[] = 'Некорректный год издания.';
}

// 3. Создать объект Book и передать его Eshop::addItemToCatalog()
if (!$errors) {
    $book = new Book($title, $author, $price, $pubyear);

    if (Eshop::addItemToCatalog($book)) {
        // 4. Успех — переадресация обратно на форму
        $_SESSION['success'] = 'Книга «' . $title . '» добавлена в каталог.';
        header('Location: ' . url('admin/add_item_to_catalog.php'));
        exit;
    }

    $errors[] = 'Не удалось добавить товар: ' . Eshop::$lastError;
}

// 5. Неудача — сообщение на форме
$_SESSION['errors'] = $errors;
header('Location: ' . url('admin/add_item_to_catalog.php'));
exit;
