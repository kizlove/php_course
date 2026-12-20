<?php
/**
 * Задание «Глухая бабушка» (PHP CLI).
 *
 * Правила:
 *  - фраза без «!» на конце                       → «АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!»
 *  - фраза с «!» на конце (крик)                  → «НЕТ, НИ РАЗУ С <год> ГОДА!»
 *                                                   год случайный из 1930–1950,
 *                                                   каждый раз новый
 *  - «ПОКА!» три раза подряд (три отдельные
 *    строки)                                      → «ДО СВИДАНИЯ, МИЛЫЙ!» и выход
 *  - «ПОКА! ПОКА! ПОКА!» в одной строке — это один
 *    крик, разговор продолжается
 *
 * Запуск: php grandma.php
 */
declare(strict_types=1);

const GREETING       = 'ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!';
const DEAF_REPLY     = 'АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!';
const YEAR_REPLY     = 'НЕТ, НИ РАЗУ С %d ГОДА!';
const FAREWELL_REPLY = 'ДО СВИДАНИЯ, МИЛЫЙ!';
const FAREWELL       = 'ПОКА!';
const FAREWELL_TIMES = 3;
const YEAR_MIN       = 1930;
const YEAR_MAX       = 1950;

/**
 * Случайный год из диапазона, не совпадающий с предыдущим.
 */
function nextYear(?int $previous): int
{
    do {
        $year = random_int(YEAR_MIN, YEAR_MAX);
    } while ($year === $previous);

    return $year;
}

function isShout(string $phrase): bool
{
    return str_ends_with($phrase, '!');
}

$lastYear = null;
$farewellCount = 0;

echo GREETING . PHP_EOL;

while (($line = fgets(STDIN)) !== false) {
    $phrase = trim($line);

    // Прощание считается, только если «ПОКА!» — отдельная строка.
    if (mb_strtoupper($phrase) === FAREWELL) {
        $farewellCount++;

        if ($farewellCount >= FAREWELL_TIMES) {
            echo FAREWELL_REPLY . PHP_EOL;
            break;
        }

        // Бабушка притворяется, что не расслышала прощание.
        $lastYear = nextYear($lastYear);
        echo sprintf(YEAR_REPLY, $lastYear) . PHP_EOL;
        continue;
    }

    // Любая другая строка сбрасывает счётчик прощаний.
    $farewellCount = 0;

    if (isShout($phrase)) {
        $lastYear = nextYear($lastYear);
        echo sprintf(YEAR_REPLY, $lastYear) . PHP_EOL;
    } else {
        echo DEAF_REPLY . PHP_EOL;
    }
}
