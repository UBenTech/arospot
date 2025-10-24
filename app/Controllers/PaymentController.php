<?php

namespace App\Controllers;

use App\Models\Plan;
use App\Models\User;
use App\Models\Payment;
use App\Services\PesapalService;
use App\Support\Validator;
use Ramsey\Uuid\Uuid;

class PaymentController
{
    public function createOrder(): void
    {
        // 1. Validation
        $validator = new Validator($_POST);
        if (!$validator->validate(['plan_id' => 'required|numeric', 'phone' => 'required'])) {
            // Simple error handling. In a real app, you'd redirect back with errors.
            die('Validation failed.');
        }

        $planId = (int)$_POST['plan_id'];
        $phone = $_POST['phone']; // Basic sanitization needed in a real app

        // 2. Find Plan
        $plan = Plan::find($planId);
        if (!$plan) {
            die('Plan not found.');
        }

        // 3. Find or Create User
        $user = User::findByPhone($phone);
        if (!$user) {
            $user = new User();
            $user->name = 'User ' . $phone; // Generic name
            $user->phone = $phone;
            $user->password_hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT); // Random password
            $user->role = 'user';
            $user->status = 1;
            $user->save();
        }

        // 4. Create Pending Payment
        $payment = new Payment();
        $payment->user_id = $user->id;
        $payment->plan_id = $plan->id;
        $payment->amount_cents = $plan->price_cents;
        $payment->currency = $plan->currency;
        $payment->status = 'pending';
        $payment->merchant_ref = Uuid::uuid4()->toString();
        $payment->metadata = json_encode(['phone' => $phone]);
        $payment->save();

        // 5. Call Pesapal Service
        $pesapal = new PesapalService();
        $checkoutUrl = $pesapal->createOrder($payment);

        if ($checkoutUrl) {
            // 6. Redirect to Checkout
            header("Location: {$checkoutUrl}");
            exit();
        } else {
            die('Could not create payment order.');
        }
    }
}
