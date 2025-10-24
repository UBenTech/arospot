<?php

namespace App\Middleware;

use App\Support\Auth;

class AuthMiddleware
{
    public function handle(): void
    {
        if (!Auth::check()) {
            header('Location: /admin/login');
            exit();
        }
    }
}
