<?php

namespace App\Middleware;

use App\Support\Auth;

class RoleMiddleware
{
    private array $allowedRoles;

    public function __construct(array $allowedRoles)
    {
        $this->allowedRoles = $allowedRoles;
    }

    public function handle(): void
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, $this->allowedRoles)) {
            http_response_code(403);
            die('Access Denied: You do not have permission to access this resource.');
        }
    }
}
