<?php
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'includes/hotspot.php';

// --- Mobile Money Integration ---
// This would be hit by your M-Pesa gateway or aggregator.
// We'll simulate it with GET parameters.
$transaction_id = $_GET['transaction_id'] ?? null;
$mm_ref = $_GET['mm_ref'] ?? 'MM_MOCK_' . strtoupper(bin2hex(random_bytes(6)));

if (!$transaction_id) {
    http_response_code(400);
    die('Bad Request: Transaction ID is missing.');
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare('SELECT t.*, p.duration_hours FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.id = ? AND t.status = "pending" FOR UPDATE');
    $stmt->execute([$transaction_id]);
    $transaction = $stmt->fetch();

    if (!$transaction) {
        $pdo->rollBack();
        die('Transaction not found or already processed.');
    }

    $stmt = $pdo->prepare('UPDATE transactions SET status = "paid", transaction_reference = ? WHERE id = ?');
    $stmt->execute([$mm_ref, $transaction_id]);

    $expires_at = date('Y-m-d H:i:s', time() + ($transaction['duration_hours'] * 3600));
    $stmt = $pdo->prepare('INSERT INTO subscriptions (transaction_id, mac_address, expires_at, is_active) VALUES (?, ?, ?, 1)');
    $stmt->execute([$transaction_id, $transaction['mac_address'], $expires_at]);

    $activation_success = activateDeviceOnRouter($transaction['mac_address'], $transaction['duration_hours']);

    if (!$activation_success) {
        throw new Exception('Failed to activate device on the router.');
    }

    $pdo->commit();

    // Respond to the gateway
    echo json_encode(['status' => 'success', 'message' => 'Transaction processed.']);

} catch (Exception $e) {
    $pdo->rollBack();
    error_log('MM Payment processing failed for transaction ' . $transaction_id . ': ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Internal Server Error.']);
}
