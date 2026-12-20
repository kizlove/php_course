<?php
/**
 * Выход из системы: Eshop::logOut() → на страницу входа.
 */
declare(strict_types=1);

require __DIR__ . '/init.php';

Eshop::logOut();

header('Location: ' . url('enter.php'));
exit;
