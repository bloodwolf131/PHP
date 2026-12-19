<?php
declare(strict_types=1);

final class User
{
    public static function userAdd(string $login, string $password, string $email): void
    {
        Eshop::saveAdmin($login, $password, $email);
    }

    public static function userCheck(string $login): bool
    {
        return Eshop::getAdmin($login) !== null;
    }

    public static function userGet(string $login): ?array
    {
        return Eshop::getAdmin($login);
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function isAdmin(): bool
    {
        return !empty($_SESSION['admin_id']);
    }

    public static function login(string $login, string $password): bool
    {
        $user = self::userGet($login);
        if (!$user || !password_verify($password, $user['password'])) return false;
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_login'] = $user['login'];
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }
}
