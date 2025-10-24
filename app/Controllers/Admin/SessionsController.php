<?php

namespace App\Controllers\Admin;

use App\Services\RadiusService;
use App\Support\View;

class SessionsController
{
    public function index(): void
    {
        View::render('admin/sessions/index', [
            'title' => 'Active Sessions',
        ], 'admin/layout');
    }

    public function disconnect(int $id): void
    {
        // 1. Find the session
        // $session = Session::find($id);
        // if (!$session) { die('Session not found.'); }

        // 2. Call the Radius service
        // $radius = new RadiusService();
        // $success = $radius->disconnect($session->user->phone, $session->ip_addr, $session->radius_session_id);

        // 3. Redirect back with a message
        // header('Location: /admin/sessions');
        // exit();
        die("Disconnect logic for session {$id} to be implemented.");
    }
}
