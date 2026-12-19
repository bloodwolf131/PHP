<main class="narrow"><h1>Вход в админ-панель</h1><?php if (!empty($error)): ?><div class="notice"><?= e($error) ?></div><?php endif; ?>
<form class="panel" method="post" action="/login"><label>Логин<input name="login" required autocomplete="username"></label><label>Пароль<input type="password" name="password" required autocomplete="current-password"></label><button>Войти</button></form></main>
