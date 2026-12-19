<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/Eshop.class.php';
require_once __DIR__ . '/Basket.class.php';
require_once __DIR__ . '/User.class.php';

$configFile = dirname(__DIR__) . '/config.php';
$config = file_exists($configFile) ? require $configFile : require dirname(__DIR__) . '/config.example.php';
Eshop::init($config);
$basket = new Basket();

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function isAdmin(): bool { return !empty($_SESSION['admin_id']); }
function requireAdmin(): void { if (!isAdmin()) redirect('/login'); }
