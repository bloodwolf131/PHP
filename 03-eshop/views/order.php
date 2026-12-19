<main class="narrow"><h1>Оформление заказа</h1><p><a href="/basket">← Вернуться в корзину</a></p>
<?php if ($basket->isEmpty()): ?><div class="notice">Сначала добавьте товары в корзину.</div><?php else: ?>
<form class="panel" method="post" action="/order/save">
<label>Заказчик<input name="customer" required maxlength="120"></label>
<label>Email<input type="email" name="email" required maxlength="190"></label>
<label>Телефон<input type="tel" name="phone" required maxlength="40"></label>
<label>Адрес доставки<textarea name="address" required maxlength="500"></textarea></label>
<button>Подтвердить заказ</button></form><?php endif; ?></main>
