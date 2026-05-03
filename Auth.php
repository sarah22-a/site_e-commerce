<?php

class Auth
{
    public static function userId(): ?int
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        return (int)$_SESSION['user_id'];
    }

    public static function user(): ?array
    {
        $id = self::userId();
        if (!$id) {
            return null;
        }
        return User::findById($id);
    }

    public static function check(): bool
    {
        return self::userId() !== null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login');
        }
    }

    public static function login(int $userId): void
    {
        $_SESSION['user_id'] = $userId;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id']);
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION[CSRF_SESSION_KEY])) {
            $_SESSION[CSRF_SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return (string)$_SESSION[CSRF_SESSION_KEY];
    }

    public static function verifyCsrf(string $token): void
    {
        $expected = self::csrfToken();
        if (!$token || !hash_equals($expected, $token)) {
            throw new Exception('Invalid CSRF token.');
        }
    }
}

