<?php

// bootstrap/routes.php

use App\Support\Router;

// These classes don't exist yet, but we'll create them soon.
// We'll add the use statements as we create the controllers.

$router = new Router();

// Public/Portal Routes
$router->get('/', ['App\Controllers\PortalController', 'splash']);
$router->get('/plans', ['App\Controllers\PortalController', 'plans']);
$router->post('/login', ['App\Controllers\PortalController', 'login']);
$router->post('/pay', ['App\Controllers\PaymentController', 'createOrder']);
$router->get('/status', ['App\Controllers\PortalController', 'status']);
$router->get('/success', ['App\Controllers\PortalController', 'success']);

// Webhook Routes
$router->post('/webhook/pesapal', ['App\Controllers\WebhookController', 'pesapal']);

// Admin Routes
$router->get('/admin/login', ['App\Controllers\Admin\AuthController', 'showLoginForm']);
$router->post('/admin/login', ['App\Controllers\Admin\AuthController', 'login'])->middleware('App\Middleware\CsrfMiddleware');
$router->get('/admin/logout', ['App\Controllers\Admin\AuthController', 'logout']);

$router->get('/admin', ['App\Controllers\Admin\DashboardController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'network_admin', 'billing', 'support', 'accountant']);

// Users
$router->get('/admin/users', ['App\Controllers\Admin\UsersController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'network_admin']);
$router->get('/admin/users/create', ['App\Controllers\Admin\UsersController', 'create'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin']);
$router->post('/admin/users', ['App\Controllers\Admin\UsersController', 'store'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin']);
$router->get('/admin/users/{id}/edit', ['App\Controllers\Admin\UsersController', 'edit'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');
$router->post('/admin/users/{id}', ['App\Controllers\Admin\UsersController', 'update'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');
$router->post('/admin/users/{id}/delete', ['App\Controllers\Admin\UsersController', 'destroy'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');

// Plans
$router->get('/admin/plans', ['App\Controllers\Admin\PlansController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing']);
$router->get('/admin/plans/create', ['App\Controllers\Admin\PlansController', 'create'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin']);
$router->post('/admin/plans', ['App\Controllers\Admin\PlansController', 'store'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin']);
$router->get('/admin/plans/{id}/edit', ['App\Controllers\Admin\PlansController', 'edit'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');
$router->post('/admin/plans/{id}', ['App\Controllers\Admin\PlansController', 'update'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');
$router->post('/admin/plans/{id}/delete', ['App\Controllers\Admin\PlansController', 'destroy'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');

// Payments
$router->get('/admin/payments', ['App\Controllers\Admin\PaymentsController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing', 'accountant']);

$router->post('/admin/payments/refund', ['App\Controllers\Admin\PaymentsController', 'refund'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing'])
    ->middleware('App\Middleware\CsrfMiddleware');

// Vouchers
$router->post('/admin/vouchers', ['App\Controllers\Admin\VouchersController', 'store'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing'])
    ->middleware('App\Middleware\CsrfMiddleware');

// Reports
$router->get('/admin/reports/revenue', ['App\Controllers\Admin\ReportsController', 'revenue'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'accountant']);

$router->get('/admin/reports/traffic', ['App\Controllers\Admin\ReportsController', 'traffic'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'network_admin']);

// Agents
$router->get('/admin/agents', ['App\Controllers\Admin\AgentsController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing']);

$router->post('/admin/agents/topup', ['App\Controllers\Admin\AgentsController', 'topup'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'billing'])
    ->middleware('App\Middleware\CsrfMiddleware');

// Sessions
$router->get('/admin/sessions', ['App\Controllers\Admin\SessionsController', 'index'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'network_admin', 'support']);

$router->post('/admin/sessions/{id}/disconnect', ['App\Controllers\Admin\SessionsController', 'disconnect'])
    ->middleware('App\Middleware\AuthMiddleware')
    ->middleware('App\Middleware\RoleMiddleware', ['super_admin', 'network_admin'])
    ->middleware('App\Middleware\CsrfMiddleware');


return $router;
