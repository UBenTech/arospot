<?php

namespace App\Support;

class CSRF
{
    public static function generate(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    public static function token(): string
    {
        return $_SESSION['csrf_token'] ?? '';
    }

    public static function verify(string $token): bool
    {
        if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
            // Token is valid, unset it to prevent reuse
            unset($_SESSION['csrf_token']);
            return true;
        }
        return false;
    }

    public static function input(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }
}
