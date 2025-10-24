<?php

namespace App\Middleware;

use App\Support\CSRF;

class CsrfMiddleware
{
    public function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CSRF::verify($_POST['csrf_token'])) {
                http_response_code(403);
                die('CSRF token mismatch.');
            }
        }
    }
}
