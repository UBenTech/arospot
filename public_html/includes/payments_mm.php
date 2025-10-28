<?php
/**
 * Gets mobile money payment instructions.
 *
 * [STUB] This function is a placeholder. A real-world implementation
 * for mobile money (like M-Pesa) would typically involve:
 * 1. An integration with a mobile money API provider (e.g., Safaricom Daraja API).
 * 2. Initiating a "STK Push" which sends a payment prompt directly to the user's phone.
 * 3. Providing a callback URL to receive the payment notification.
 * 4. The instructions here are for a manual "Pay Bill" process, which is less automated.
 *
 * @param int $transaction_id The ID of the transaction.
 * @param int $plan_id The ID of the plan.
 * @return string The payment instructions.
 */
function getMobileMoneyInstructions($transaction_id, $plan_id) {
    // [STUB] This returns static HTML instructions. A real system would
    // ideally trigger an STK Push for a better user experience.
    return '<h2>Pay with M-Pesa</h2>
            <ol class="list-decimal list-inside text-left mx-auto max-w-sm">
                <li class="mb-2">Go to the M-Pesa menu on your phone.</li>
                <li class="mb-2">Select "Lipa na M-Pesa".</li>
                <li class="mb-2">Select "Pay Bill".</li>
                <li class="mb-2">Enter Business Number: <strong>123456</strong>.</li>
                <li class="mb-2">Enter Account Number: <strong>' . $transaction_id . '</strong>.</li>
                <li class="mb-2">Enter the amount for your selected plan.</li>
                <li class="mb-2">Enter your M-Pesa PIN and send.</li>
            </ol>';
}
