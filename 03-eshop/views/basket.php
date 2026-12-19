<main><h1>Ваша корзина</h1><p><a href="/catalog">← Вернуться в каталог</a></p>
<?php $total = 0; ?>
<?php if (!$books): ?><div class="notice">Корзина пуста.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>Название</th><th>Автор</th><th>Год</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead><tbody>
<?php foreach ($books as $book): $qty = $basket->read()[$book['id']] ?? 0; $sum = $qty * (float)$book['price']; $total += $sum; ?>
<tr><td><?= e($book['title']) ?></td><td><?= e($book['author']) ?></td><td><?= e($book['pubyear']) ?></td><td><?= number_format((float)$book['price'],2,',',' ') ?> ₽</td><td><?= $qty ?></td><td><?= number_format($sum,2,',',' ') ?> ₽</td><td><form method="post" action="/basket/remove"><input type="hidden" name="item_id" value="<?= (int)$book['id'] ?>"><button class="danger">Удалить</button></form></td></tr>
<?php endforeach; ?></tbody></table></div>
<h2 class="total">Итого: <?= number_format($total,2,',',' ') ?> ₽</h2><a class="button" href="/order">Оформить заказ</a>
<?php endif; ?></main>
