<?php

// public/index.php

// Register the Composer autoloader.
$router = require __DIR__ . '/../bootstrap/app.php';

// Dispatch the request.
$router->dispatch();
