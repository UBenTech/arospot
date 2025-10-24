<?php

namespace App\Support;

use App\Models\User;

class Auth
{
    public static function user(): ?User
    {
        if (isset($_SESSION['user_id'])) {
            return User::find($_SESSION['user_id']);
        }
        return null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function attempt(string $phone, string $password): bool
    {
        $user = User::findByPhone($phone);

        if ($user && password_verify($password, $user->password_hash)) {
            $_SESSION['user_id'] = $user->id;
            return true;
        }

        return false;
    }

    public static function login(User $user): void
    {
        $_SESSION['user_id'] = $user->id;
    }

    public static function logout(): void
    {
        session_unset();
        session_destroy();
    }
}
