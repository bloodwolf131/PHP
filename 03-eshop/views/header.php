<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Книжный магазин</title><link rel="stylesheet" href="/assets/style.css"></head><body>
<header><a class="brand" href="/catalog">Книжная полка</a><nav><a href="/catalog">Каталог</a><a href="/basket">Корзина</a><?php if (isAdmin()): ?><a href="/admin">Админ-панель</a><a href="/logout">Выйти</a><?php else: ?><a href="/login">Вход</a><?php endif; ?></nav></header>
