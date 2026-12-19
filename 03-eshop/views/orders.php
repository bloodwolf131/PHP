<main><h1>Поступившие заказы</h1><p><a href="/admin">← В админ-панель</a></p>
<?php if (!$orders): ?><div class="notice">Заказов пока нет.</div><?php endif; ?>
<?php foreach ($orders as $order): $items = Eshop::getOrderedItems((int)$order['id']); $sum = 0; ?>
<section class="panel order"><h2>Заказ №<?= (int)$order['id'] ?></h2><p><b>Заказчик:</b> <?= e($order['customer']) ?></p><p><b>Email:</b> <?= e($order['email']) ?></p><p><b>Телефон:</b> <?= e($order['phone']) ?></p><p><b>Адрес:</b> <?= e($order['address']) ?></p><p><b>Дата:</b> <?= e($order['created']) ?></p>
<div class="table-wrap"><table><thead><tr><th>Книга</th><th>Автор</th><th>Год</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead><tbody>
<?php foreach ($items as $item): $line = (float)$item['price'] * (int)$item['quantity']; $sum += $line; ?><tr><td><?= e($item['title']) ?></td><td><?= e($item['author']) ?></td><td><?= e($item['pubyear']) ?></td><td><?= number_format((float)$item['price'],2,',',' ') ?> ₽</td><td><?= (int)$item['quantity'] ?></td><td><?= number_format($line,2,',',' ') ?> ₽</td></tr><?php endforeach; ?>
</tbody></table></div><h3>Итого: <?= number_format($sum,2,',',' ') ?> ₽</h3></section><?php endforeach; ?></main>
