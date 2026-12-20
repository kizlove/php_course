<?php
/**
 * Настройки подключения к базе данных MySQL/MariaDB.
 *
 * Значения можно переопределить переменными окружения ESHOP_DB_*,
 * но по умолчанию используются стандартные для XAMPP/OpenServer.
 */
declare(strict_types=1);

define('DB_HOST', getenv('ESHOP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', (int)(getenv('ESHOP_DB_PORT') ?: 3306));
define('DB_NAME', getenv('ESHOP_DB_NAME') ?: 'eshop');
define('DB_USER', getenv('ESHOP_DB_USER') ?: 'root');
define('DB_PASS', getenv('ESHOP_DB_PASS') !== false ? getenv('ESHOP_DB_PASS') : '');

define('ES_COOKIE', 'eshop');            // имя cookie корзины
define('ES_COOKIE_LIFE', 60 * 60 * 24 * 30); // 30 дней
