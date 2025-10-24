<?php

namespace App\Controllers\Admin;

use App\Support\View;
// use App\Models\Voucher;

class VouchersController
{
    public function index(): void
    {
        View::render('admin/vouchers/index', [
            'title' => 'Manage Vouchers',
        ], 'admin/layout');
    }

    public function store(): void
    {
        // Logic to generate and save a new voucher
        die('Voucher generation logic to be implemented.');
    }
}
