<?php
/**
 * Проверка введённого кода.
 *
 * Сверяет ответ пользователя со строкой, сохранённой в сессии при генерации
 * картинки (captcha.php). После проверки код удаляется — он одноразовый.
 */
declare(strict_types=1);

session_start();

$cfg = require __DIR__ . '/config.php';

$expected = (string)($_SESSION[$cfg['session_key']] ?? '');
$input    = trim((string)($_POST['captcha'] ?? ''));

unset($_SESSION[$cfg['session_key']]);

if ($expected === '') {
    $status  = 'error';
    $message = 'Код устарел. Обновите картинку и попробуйте снова.';
} elseif (strcasecmp($expected, $input) === 0) {
    $status  = 'ok';
    $message = 'Верно! Код совпал с изображением.';
} else {
    $status  = 'error';
    $message = 'Неверно. Введённый код не совпал с изображением. Попробуйте ещё раз.';
}

$_SESSION['captcha_status']  = $status;
$_SESSION['captcha_message'] = $message;

header('Location: index.php');
exit;
