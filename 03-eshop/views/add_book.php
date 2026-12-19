<main class="narrow"><h1>Добавление книги</h1><p><a href="/admin">← В админ-панель</a></p><form class="panel" method="post" action="/admin/book/save">
<label>Название<input name="title" required maxlength="255"></label><label>Автор<input name="author" required maxlength="255"></label>
<label>Год издания<input type="number" name="pubyear" min="1" max="2100" required></label><label>Цена, руб.<input type="number" name="price" min="0.01" step="0.01" required></label><button>Сохранить книгу</button></form></main>
