<?php

namespace App\Controllers\Admin;

use App\Support\View;

class AgentsController
{
    public function index(): void
    {
        View::render('admin/agents/index', [
            'title' => 'Manage Agents',
        ], 'admin/layout');
    }

    public function topup(): void
    {
        // Logic for agent float top-up
        die('Agent top-up logic to be implemented.');
    }
}
