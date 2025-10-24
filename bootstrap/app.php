<?php

// bootstrap/app.php

// Set timezone and error reporting
date_default_timezone_set('UTC');
ini_set('display_errors', 1); // Should be 0 in production
ini_set('display_startup_errors', 1); // Should be 0 in production
error_reporting(E_ALL);

// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

// Load configuration
$config = require_once __DIR__ . '/../config/config.php';

// Generate CSRF token
App\Support\CSRF::generate();

// Load routes and return the router instance
$router = require_once __DIR__ . '/routes.php';

return $router;
