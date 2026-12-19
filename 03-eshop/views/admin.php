<main><h1>Администрирование</h1><p>Здравствуйте, <?= e($_SESSION['admin_login'] ?? 'администратор') ?>.</p>
<div class="admin-links"><a class="panel" href="/admin/book">＋ Добавить книгу</a><a class="panel" href="/admin/orders">▤ Просмотреть заказы</a><a class="panel" href="/admin/user">＋ Добавить администратора</a></div></main>
