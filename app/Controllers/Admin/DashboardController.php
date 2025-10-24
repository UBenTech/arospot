<?php

namespace App\Controllers\Admin;

use App\Support\View;

class DashboardController
{
    public function index(): void
    {
        // Real data from the database
        $stats = [
            'todayRevenue' => 'UGX ' . number_format(\App\Models\Payment::getTodayRevenue() / 100),
            'activeSessions' => \App\Models\Session::getActiveSessionCount(),
            'newUsers' => \App\Models\User::getNewUsersTodayCount(),
            'failedPayments' => \App\Models\Payment::getFailedPaymentsTodayCount(),
        ];

        $charts = [
            'revenueLast30Days' => \App\Models\Payment::getRevenueLast30Days(),
            'topPlans' => \App\Models\Plan::getTopPlans(),
        ];

        View::render('admin/dashboard', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'charts' => $charts,
        ], 'admin/layout');
    }
}
