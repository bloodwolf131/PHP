<?php
declare(strict_types=1);
require __DIR__ . '/core/init.php';
Eshop::createDefaultAdminIfNeeded();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($path === '/' || $path === '/catalog') {
        $books = Eshop::getItemsFromCatalog();
        require __DIR__ . '/views/header.php';
        require __DIR__ . '/views/catalog.php';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/basket') {
        $books = Eshop::getItemsForBasket($basket->read());
        require __DIR__ . '/views/header.php';
        require __DIR__ . '/views/basket.php';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/basket/add' && $method === 'POST') {
        $basket->add((int)($_POST['item_id'] ?? 0));
        redirect('/basket');
    } elseif ($path === '/basket/remove' && $method === 'POST') {
        $basket->remove((int)($_POST['item_id'] ?? 0));
        redirect('/basket');
    } elseif ($path === '/order' && $method === 'GET') {
        require __DIR__ . '/views/header.php';
        require __DIR__ . '/views/order.php';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/order/save' && $method === 'POST') {
        if ($basket->isEmpty()) redirect('/basket');
        $order = new Order(trim($_POST['customer'] ?? ''), trim($_POST['email'] ?? ''),
            trim($_POST['phone'] ?? ''), trim($_POST['address'] ?? ''), $basket->read());
        if (!$order->customer || !filter_var($order->email, FILTER_VALIDATE_EMAIL) || !$order->address) {
            throw new InvalidArgumentException('Проверьте имя, email и адрес доставки.');
        }
        $id = Eshop::saveOrder($order);
        $basket->create();
        $message = "Заказ №{$id} успешно оформлен.";
        require __DIR__ . '/views/header.php';
        echo '<main><h1>' . e($message) . '</h1><p><a href="/catalog">Вернуться в каталог</a></p></main>';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/login' && $method === 'GET') {
        require __DIR__ . '/views/header.php';
        require __DIR__ . '/views/login.php';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/login' && $method === 'POST') {
        if (User::login(trim($_POST['login'] ?? ''), (string)($_POST['password'] ?? ''))) {
            redirect('/admin');
        }
        $error = 'Неверный логин или пароль.';
        require __DIR__ . '/views/header.php';
        require __DIR__ . '/views/login.php';
        require __DIR__ . '/views/footer.php';
    } elseif ($path === '/logout') {
        User::logout();
        redirect('/catalog');
    } elseif (str_starts_with($path, '/admin')) {
        requireAdmin();
        if ($path === '/admin') {
            require __DIR__ . '/views/header.php';
            require __DIR__ . '/views/admin.php';
            require __DIR__ . '/views/footer.php';
        } elseif ($path === '/admin/book' && $method === 'GET') {
            require __DIR__ . '/views/header.php';
            require __DIR__ . '/views/add_book.php';
            require __DIR__ . '/views/footer.php';
        } elseif ($path === '/admin/book/save' && $method === 'POST') {
            $book = new Book(trim($_POST['title'] ?? ''), trim($_POST['author'] ?? ''),
                (float)($_POST['price'] ?? 0), (int)($_POST['pubyear'] ?? 0));
            if (!$book->title || !$book->author || $book->price <= 0 || $book->pubyear < 1) {
                throw new InvalidArgumentException('Заполните все поля корректно.');
            }
            Eshop::addItemToCatalog($book);
            redirect('/admin');
        } elseif ($path === '/admin/orders') {
            $orders = Eshop::getOrders();
            require __DIR__ . '/views/header.php';
            require __DIR__ . '/views/orders.php';
            require __DIR__ . '/views/footer.php';
        } elseif ($path === '/admin/user' && $method === 'GET') {
            require __DIR__ . '/views/header.php';
            require __DIR__ . '/views/add_user.php';
            require __DIR__ . '/views/footer.php';
        } elseif ($path === '/admin/user/save' && $method === 'POST') {
            $login = trim($_POST['login'] ?? '');
            $password = (string)($_POST['password'] ?? '');
            $email = trim($_POST['email'] ?? '');
            if (strlen($login) < 3 || strlen($password) < 8 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException('Логин — от 3 символов, пароль — от 8, email должен быть корректным.');
            }
            Eshop::saveAdmin($login, $password, $email);
            redirect('/admin');
        } else {
            http_response_code(404);
            echo 'Страница не найдена';
        }
    } else {
        http_response_code(404);
        require __DIR__ . '/views/header.php';
        echo '<main><h1>404 — страница не найдена</h1><a href="/catalog">В каталог</a></main>';
        require __DIR__ . '/views/footer.php';
    }
} catch (Throwable $exception) {
    http_response_code(400);
    require __DIR__ . '/views/header.php';
    echo '<main class="notice"><h1>Не удалось выполнить действие</h1><p>' . e($exception->getMessage()) . '</p><p><a href="javascript:history.back()">Назад</a></p></main>';
    require __DIR__ . '/views/footer.php';
}
