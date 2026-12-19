<?php
declare(strict_types=1);

final class Basket
{
    private const COOKIE = 'eshop_basket';
    private array $items = [];

    public function __construct()
    {
        $raw = $_COOKIE[self::COOKIE] ?? '';
        if ($raw !== '') {
            $decoded = json_decode((string)$raw, true);
            if (is_array($decoded)) {
                foreach ($decoded as $id => $quantity) {
                    $id = filter_var($id, FILTER_VALIDATE_INT);
                    $quantity = filter_var($quantity, FILTER_VALIDATE_INT);
                    if ($id && $quantity && $quantity > 0) $this->items[$id] = min($quantity, 99);
                }
            }
        }
    }

    public function add(int $id, int $quantity = 1): void
    {
        if ($id > 0) $this->items[$id] = min(99, ($this->items[$id] ?? 0) + max(1, $quantity));
        $this->save();
    }

    public function remove(int $id): void
    {
        unset($this->items[$id]);
        $this->save();
    }

    public function save(): void
    {
        setcookie(self::COOKIE, json_encode($this->items), [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => isset($_SERVER['HTTPS']),
        ]);
        $_COOKIE[self::COOKIE] = json_encode($this->items);
    }

    public function create(): void { $this->items = []; $this->save(); }
    public function read(): array { return $this->items; }
    public function count(): int { return array_sum($this->items); }
    public function isEmpty(): bool { return !$this->items; }
}
