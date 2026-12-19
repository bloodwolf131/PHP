<main><div class="page-title"><div><h1>Каталог книг</h1><p>Выберите книги и добавьте их в корзину.</p></div><span class="pill">В корзине: <?= $basket->count() ?></span></div>
<div class="books">
<?php if (!$books): ?><p>Каталог пока пуст. Добавьте книги через админ-панель.</p><?php endif; ?>
<?php foreach ($books as $book): ?><article class="book"><div class="book-cover">BOOK</div><h2><?= e($book['title']) ?></h2><p><?= e($book['author']) ?></p><p>Год издания: <?= e($book['pubyear']) ?></p><strong><?= number_format((float)$book['price'], 2, ',', ' ') ?> ₽</strong>
<form method="post" action="/basket/add"><input type="hidden" name="item_id" value="<?= (int)$book['id'] ?>"><button>В корзину</button></form></article><?php endforeach; ?>
</div></main>
