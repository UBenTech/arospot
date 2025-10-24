<?php

namespace App\Controllers;

use App\Models\Payment;
use App\Models\Session;
use App\Services\PesapalService;
use DateTime;
use App\Models\Plan;

class WebhookController
{
    public function pesapal(): void
    {
        // Get notification type and merchant reference from the request
        $notificationType = $_GET['notificationType'] ?? null;
        $merchantRef = $_GET['merchantReference'] ?? null;

        if (!$notificationType || !$merchantRef) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing parameters']);
            return;
        }

        // Verify the transaction status with Pesapal
        $pesapal = new PesapalService();
        $status = $pesapal->getStatusByRef($merchantRef);

        if ($status === 'COMPLETED') {
            $payment = Payment::findByMerchantRef($merchantRef);

            if ($payment && $payment->status === 'pending') {
                // 1. Update Payment
                $payment->status = 'confirmed';
                $payment->paid_at = (new DateTime())->format('Y-m-d H:i:s');
                // You might get more details from the getStatusByRef response to save here
                $payment->save();

                // 2. Create Session
                $plan = Plan::find($payment->plan_id);
                if ($plan) {
                    $session = new Session();
                    $session->user_id = $payment->user_id;
                    $session->plan_id = $payment->plan_id;
                    $session->status = 'active';
                    $session->start_at = (new DateTime())->format('Y-m-d H:i:s');

                    $endDate = new DateTime();
                    if ($plan->duration_minutes) {
                        $endDate->modify("+{$plan->duration_minutes} minutes");
                    } else {
                        // For data plans, you might set a longer expiry, e.g., 30 days
                        $endDate->modify("+30 days");
                    }
                    $session->end_at = $endDate->format('Y-m-d H:i:s');
                    $session->save();
                }
            }
        }

        // Respond to Pesapal
        http_response_code(200);
        echo json_encode(['result' => 'ok']);
    }
}
