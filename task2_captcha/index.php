<?php
/**
 * Форма CAPTCHA: картинка + поле ввода + кнопка «Проверить».
 */
declare(strict_types=1);

session_start();

$message = $_SESSION['captcha_message'] ?? null;
$status  = $_SESSION['captcha_status'] ?? null;
unset($_SESSION['captcha_message'], $_SESSION['captcha_status']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CAPTCHA — проверка</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
               font: 16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
               background: #f4f5fa; color: #1f2430; }
        .card { width: min(660px, 92vw); background: #fff; border: 1px solid #e3e6ef;
                border-radius: 14px; padding: 24px 28px 28px; }
        h1 { margin: 0 0 16px; font-size: 24px; }
        .captcha-img { display: block; width: 100%; height: auto; border-radius: 8px;
                       border: 1px solid #e3e6ef; }
        .row { display: flex; gap: 12px; margin-top: 16px; }
        .row input { flex: 1; padding: 11px 14px; font-size: 17px; border: 1px solid #c9cfdd;
                     border-radius: 8px; letter-spacing: 2px; text-transform: uppercase; }
        .row input:focus { outline: 2px solid #b9c8ff; border-color: #2f5bea; }
        .row button { padding: 11px 22px; font-size: 16px; border: 0; border-radius: 8px;
                      background: #2f5bea; color: #fff; cursor: pointer; }
        .row button:hover { background: #2347c4; }
        .hint { margin: 12px 0 0; color: #6b7280; font-size: 14px; }
        .hint a { color: #2f5bea; }
        .alert { padding: 10px 14px; border-radius: 8px; margin: 0 0 16px; }
        .alert.ok    { background: #e7f6ec; color: #146c3a; }
        .alert.error { background: #fdecea; color: #b42318; }
    </style>
</head>
<body>
<main class="card">
    <h1>Введите код с картинки</h1>

    <?php if ($message !== null): ?>
        <div class="alert <?= $status === 'ok' ? 'ok' : 'error' ?>">
            <?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form action="check.php" method="post">
        <img class="captcha-img" src="captcha.php?<?= time() ?>" alt="CAPTCHA" width="600" height="150">
        <div class="row">
            <input type="text" name="captcha" maxlength="10" autocomplete="off"
                   placeholder="Код с картинки" required autofocus>
            <button type="submit">Проверить</button>
        </div>
        <p class="hint">
            Код состоит из 5–6 латинских букв и цифр, регистр не важен.
            <a href="index.php">Обновить картинку</a>
        </p>
    </form>
</main>
</body>
</html>
