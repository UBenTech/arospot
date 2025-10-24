<?php

namespace App\Services;

class ExportService
{
    public static function downloadPayments(array $payments): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="payments-report.csv"');

        $output = fopen('php://output', 'w');

        // Header row
        fputcsv($output, ['ID', 'User Phone', 'Plan ID', 'Amount', 'Currency', 'Status', 'Gateway', 'Merchant Ref', 'Paid At', 'Created At']);

        foreach ($payments as $payment) {
            fputcsv($output, [
                $payment['id'],
                $payment['phone'],
                $payment['plan_id'],
                $payment['amount_cents'] / 100,
                $payment['currency'],
                $payment['status'],
                $payment['gateway'],
                $payment['merchant_ref'],
                $payment['paid_at'],
                $payment['created_at'],
            ]);
        }

        fclose($output);
    }

    public static function downloadSessions(array $sessions): void
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sessions-report.csv"');

        $output = fopen('php://output', 'w');

        // Header row
        fputcsv($output, ['ID', 'User Phone', 'Plan ID', 'Status', 'Start At', 'End At', 'IP Address', 'MAC Address']);

        foreach ($sessions as $session) {
            fputcsv($output, [
                $session['id'],
                $session['phone'],
                $session['plan_id'],
                $session['status'],
                $session['start_at'],
                $session['end_at'],
                $session['ip_addr'],
                $session['mac_addr'],
            ]);
        }

        fclose($output);
    }
}
