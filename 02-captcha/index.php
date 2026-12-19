<?php
declare(strict_types=1);
session_start();
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entered = strtolower(trim((string)($_POST['captcha'] ?? '')));
    $expected = strtolower((string)($_SESSION['captcha_code'] ?? ''));
    $result = ($expected !== '' && hash_equals($expected, $entered));
    unset($_SESSION['captcha_code']);
}
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Проверка CAPTCHA</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f5f8;margin:0;padding:40px}
.card{max-width:420px;margin:30px auto;background:white;padding:28px;border-radius:12px;box-shadow:0 4px 20px #0001}
h1{text-align:center;margin-top:0}img{display:block;width:280px;height:76px;margin:20px auto}
label{display:block;margin-bottom:8px}input{box-sizing:border-box;width:100%;padding:11px;margin-bottom:14px}
button{padding:10px 20px;cursor:pointer}.result{font-weight:bold;margin-top:18px}
</style>
</head>
<body>
<div class="card">
<h1>Регистрация</h1>
<form method="post" action="">
<img src="captcha.php?<?= time() ?>" alt="Изображение CAPTCHA">
<label for="captcha">Введите строку с картинки</label>
<input id="captcha" name="captcha" autocomplete="off" maxlength="5" required>
<button type="submit">Проверить</button>
</form>
<?php if ($result !== null): ?>
<p class="result"><?= $result ? 'Правильно!' : 'Неправильно. Обновите страницу и попробуйте ещё раз.' ?></p>
<?php endif; ?>
<p><a href="./">Обновить CAPTCHA</a></p>
</div>
</body>
</html>
