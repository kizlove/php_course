<?php
/**
 * Общий инициализатор всех страниц магазина.
 *
 * Подключается первой строкой в каждой странице:
 *     require __DIR__ . '/init.php';
 *
 * Страницы админки перед подключением объявляют:
 *     define('ES_ADMIN', true);
 * — тогда init.php проверит, что администратор вошёл в систему,
 * иначе переадресует на enter.php.
 */
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Moscow');

require_once __DIR__ . '/config.php';

spl_autoload_register(static function (string $class): void {
    $file = __DIR__ . '/core/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

/**
 * Базовый путь приложения относительно корня сайта: '' или '/eshop'.
 */
function es_base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $docRoot = str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $appDir  = str_replace('\\', '/', (string)realpath(__DIR__));

    if ($docRoot !== '' && str_starts_with($appDir, $docRoot)) {
        $base = substr($appDir, strlen($docRoot));
    } else {
        $base = '';
    }

    return $base;
}

/**
 * Ссылка с учётом того, что проект может лежать в подпапке.
 */
function url(string $path = ''): string
{
    return es_base_url() . '/' . ltrim($path, '/');
}

/**
 * Экранирование вывода.
 */
function h(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/**
 * Формат цены: 1490.00 → «1 490,00 ₽».
 */
function money(float $price): string
{
    return number_format($price, 2, ',', ' ') . ' ₽';
}

Eshop::init();
Basket::init();

if (defined('ES_ADMIN') && ES_ADMIN && !Eshop::isAdmin()) {
    header('Location: ' . url('enter.php'));
    exit;
}
