<?php
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'includes/hotspot.php';

// --- Pesapal Integration ---
// In a real scenario, you would get this data from the POST request
// sent by Pesapal and verify the signature.
// For this example, we'll simulate it with GET parameters.
$transaction_id = $_GET['transaction_id'] ?? null;
$pesapal_ref = $_GET['pesapal_ref'] ?? 'PESAPAL_MOCK_' . strtoupper(bin2hex(random_bytes(6)));

if (!$transaction_id) {
    http_response_code(400);
    die('Bad Request: Transaction ID is missing.');
}

// Start a database transaction
$pdo->beginTransaction();

try {
    // 1. Find the pending transaction
    $stmt = $pdo->prepare('SELECT t.*, p.duration_hours FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.id = ? AND t.status = "pending" FOR UPDATE');
    $stmt->execute([$transaction_id]);
    $transaction = $stmt->fetch();

    if (!$transaction) {
        // Either transaction doesn't exist, or it's already processed.
        // Respond gracefully to Pesapal.
        $pdo->rollBack();
        die('Transaction not found or already processed.');
    }

    // 2. Mark the transaction as paid
    $stmt = $pdo->prepare('UPDATE transactions SET status = "paid", transaction_reference = ? WHERE id = ?');
    $stmt->execute([$pesapal_ref, $transaction_id]);

    // 3. Create the subscription
    $expires_at = date('Y-m-d H:i:s', time() + ($transaction['duration_hours'] * 3600));
    $stmt = $pdo->prepare('INSERT INTO subscriptions (transaction_id, mac_address, expires_at, is_active) VALUES (?, ?, ?, 1)');
    $stmt->execute([$transaction_id, $transaction['mac_address'], $expires_at]);

    // 4. Activate the device on the router
    $activation_success = activateDeviceOnRouter($transaction['mac_address'], $transaction['duration_hours']);

    if (!$activation_success) {
        // If activation fails, we roll back the transaction so it can be retried.
        throw new Exception('Failed to activate device on the router.');
    }

    // 5. Commit the transaction
    $pdo->commit();

    // Respond to Pesapal to acknowledge receipt
    // Pesapal requires a specific format for the response.
    echo "COMPLETED";
    // In a real scenario, the response might be formatted like:
    // "pesapal_notification_type=IPN&pesapal_transaction_tracking_id=...&pesapal_merchant_reference=..."

} catch (Exception $e) {
    $pdo->rollBack();
    error_log('Payment processing failed for transaction ' . $transaction_id . ': ' . $e->getMessage());
    http_response_code(500);
    die('Internal Server Error.');
}
