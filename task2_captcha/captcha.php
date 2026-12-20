<?php
/**
 * Генерация картинки CAPTCHA.
 *
 * Случайная строка (5–6 символов) запоминается в сессии под ключом captcha,
 * а на картинку (фон noise.jpg) наносятся символы шрифтом 20–30 pt с шагом 40 px.
 */
declare(strict_types=1);

session_start();

$cfg = require __DIR__ . '/config.php';

/* 1. Случайная строка */
$length    = random_int($cfg['min_length'], $cfg['max_length']);
$alphabet  = $cfg['alphabet'];
$lastIndex = strlen($alphabet) - 1;

$code = '';
for ($i = 0; $i < $length; $i++) {
    $code .= $alphabet[random_int(0, $lastIndex)];
}

/* 2. Храним строку в сессии — по ней check.php сверит введённые данные */
$_SESSION[$cfg['session_key']] = $code;

/* 3. Готовим холст и фон */
$width  = $cfg['width'];
$height = $cfg['height'];

$im = imagecreatetruecolor($width, $height);

$background = $cfg['background'];
$src = is_file($background) ? @imagecreatefromjpeg($background) : false;

if ($src !== false) {
    // noise.jpg меньше холста — растягиваем под размер картинки
    imagecopyresampled($im, $src, 0, 0, 0, 0, $width, $height, imagesx($src), imagesy($src));
    imagedestroy($src);
} else {
    $bg = imagecolorallocate($im, 232, 236, 210);
    imagefilledrectangle($im, 0, 0, $width, $height, $bg);
}

/* 4. Дополнительный шум — случайные точки */
for ($i = 0; $i < 450; $i++) {
    $noise = imagecolorallocatealpha(
        $im,
        random_int(0, 255),
        random_int(0, 255),
        random_int(0, 255),
        105
    );
    imagesetpixel($im, random_int(0, $width - 1), random_int(0, $height - 1), $noise);
}

/* 4.1. Полупрозрачное светлое «облако» под текстом — чтобы символы читались */
$step      = $cfg['char_step'];
$textWidth = ($length - 1) * $step + 30;

imagealphablending($im, true);
$cloud = imagecolorallocatealpha($im, 255, 255, 255, 80);
imagefilledellipse($im, (int)($width / 2), (int)($height / 2), $textWidth + 150, $height - 26, $cloud);

/* 5. Рисуем символы: шрифт 20–30 pt, шаг 40 px, небольшой наклон */
$font  = $cfg['font'];
$startX = max(10, (int)(($width - $textWidth) / 2));
$baseY  = (int)($height * 0.68);

for ($i = 0; $i < $length; $i++) {
    $size  = random_int($cfg['min_font'], $cfg['max_font']);
    $x     = $startX + $i * $step;
    $y     = $baseY + random_int(-12, 12);
    $angle = random_int(-12, 12);
    $color = imagecolorallocate($im, random_int(0, 110), random_int(0, 110), random_int(0, 110));

    imagettftext($im, $size, $angle, $x, $y, $color, $font, $code[$i]);
}

/* 6. Отдаём PNG, запрещая кэширование */
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

imagepng($im);
imagedestroy($im);
