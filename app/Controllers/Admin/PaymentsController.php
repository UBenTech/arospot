<?php

namespace App\Controllers\Admin;

use App\Support\View;
// use App\Models\Payment;

class PaymentsController
{
    public function index(): void
    {
        // $payments = Payment::findAll(); // Method to be created
        $payments = [];

        View::render('admin/payments/index', [
            'title' => 'Payments',
            'payments' => $payments
        ], 'admin/layout');
    }

    public function refund(): void
    {
        // Stub for refund logic
        die('Refund logic to be implemented.');
    }
}
