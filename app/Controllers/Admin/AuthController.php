<?php

namespace App\Controllers\Admin;

use App\Support\Auth;
use App\Support\View;

class AuthController
{
    public function showLoginForm(): void
    {
        View::render('admin/login', ['title' => 'Admin Login'], null);
    }

    public function login(): void
    {
        $phone = $_POST['phone'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($phone, $password)) {
            $user = Auth::user();
            if ($user && $user->role !== 'user') {
                header('Location: /admin');
                exit();
            }
        }

        // Redirect back with an error
        header('Location: /admin/login?error=1');
        exit();
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /admin/login');
        exit();
    }
}
