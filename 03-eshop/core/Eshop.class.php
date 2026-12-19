<?php
declare(strict_types=1);

final class Eshop
{
    private static ?PDO $db = null;

    public static function init(array $config): void
    {
        if (self::$db !== null) return;
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['name']);
        self::$db = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function db(): PDO
    {
        if (!self::$db) throw new RuntimeException('Соединение с базой данных не инициализировано.');
        return self::$db;
    }

    private static function procedure(string $sql, array $params = []): array
    {
        $stmt = self::db()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return $rows;
    }

    public static function addItemToCatalog(Book $book): void
    {
        self::procedure('CALL spAddItemToCatalog(?, ?, ?, ?)', [$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog(): array
    {
        return self::procedure('CALL spGetCatalog()');
    }

    public static function getItemsForBasket(array $basket): array
    {
        if (!$basket) return [];
        $ids = implode(',', array_map('intval', array_keys($basket)));
        return self::procedure('CALL spGetItemsForBasket(?)', [$ids]);
    }

    public static function saveOrder(Order $order): int
    {
        self::db()->beginTransaction();
        try {
            self::procedure('CALL spSaveOrder(?, ?, ?, ?, @new_order_id)', [
                $order->customer, $order->email, $order->phone, $order->address
            ]);
            $id = (int) self::db()->query('SELECT @new_order_id')->fetchColumn();
            foreach ($order->items as $itemId => $quantity) {
                self::procedure('CALL spSaveOrderedItems(?, ?, ?)', [$id, (int)$itemId, (int)$quantity]);
            }
            self::db()->commit();
            return $id;
        } catch (Throwable $e) {
            self::db()->rollBack();
            throw $e;
        }
    }

    public static function getOrders(): array
    {
        return self::procedure('CALL spGetOrders()');
    }

    public static function getOrderedItems(int $orderId): array
    {
        return self::procedure('CALL spGetOrderedItems(?)', [$orderId]);
    }

    public static function saveAdmin(string $login, string $password, string $email): void
    {
        self::procedure('CALL spSaveAdmin(?, ?, ?)', [$login, password_hash($password, PASSWORD_DEFAULT), $email]);
    }

    public static function getAdmin(string $login): ?array
    {
        $rows = self::procedure('CALL spGetAdmin(?)', [$login]);
        return $rows[0] ?? null;
    }

    public static function createDefaultAdminIfNeeded(): void
    {
        $count = (int) self::db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
        if ($count === 0) self::saveAdmin('admin', 'admin123', 'admin@example.com');
    }
}

final class Book
{
    public function __construct(
        public string $title,
        public string $author,
        public float $price,
        public int $pubyear
    ) {}
}

final class Order
{
    public function __construct(
        public string $customer,
        public string $email,
        public string $phone,
        public string $address,
        public array $items
    ) {}
}
