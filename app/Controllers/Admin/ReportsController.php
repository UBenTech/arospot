<?php

namespace App\Controllers\Admin;

use App\Services\ExportService;
use App\Support\View;
use App\Models\Payment;
use App\Models\Session;

class ReportsController
{
    public function revenue(): void
    {
        $startDate = $_GET['start_date'] ?? date('Y-m-01');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');

        $payments = Payment::findInDateRange($startDate, $endDate);

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            ExportService::downloadPayments($payments);
            return;
        }

        View::render('admin/reports/revenue', [
            'title' => 'Revenue Report',
            'payments' => $payments,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ], 'admin/layout');
    }

    public function traffic(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');

        $sessions = Session::findByDate($date);

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            ExportService::downloadSessions($sessions);
            return;
        }

        View::render('admin/reports/traffic', [
            'title' => 'Traffic Report',
            'sessions' => $sessions,
            'date' => $date,
        ], 'admin/layout');
    }
}
