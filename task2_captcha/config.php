<?php
declare(strict_types=1);

/**
 * Настройки CAPTCHA.
 */
return [
    'width'       => 600,
    'height'      => 150,
    'background'  => __DIR__ . '/noise.jpg',
    'font'        => __DIR__ . '/fonts/DejaVuSans-Bold.ttf',
    'alphabet'    => 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789',
    'min_length'  => 5,
    'max_length'  => 6,
    'min_font'    => 20,
    'max_font'    => 30,
    'char_step'   => 40,      // расстояние между символами, px
    'session_key' => 'captcha',
];
