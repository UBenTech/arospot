<?php
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'includes/hotspot.php';

// Secure this script: only admins should be able to run it.
if (!isset($_SESSION['admin_id'])) {
    // If not coming from an admin session, check for a secret key if called from a script.
    // This is a simple security measure; a more robust RBAC is recommended.
        // IMPORTANT: The MANUAL_API_KEY is defined in config.php.
    $api_key = $_GET['apikey'] ?? null;
        if ($api_key !== MANUAL_API_KEY) {
        http_response_code(403);
        die('Forbidden: You do not have permission to access this page.');
    }
}


$transaction_id = $_GET['id'] ?? null;
if (!$transaction_id) {
    die('Transaction ID is required.');
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare('SELECT t.*, p.duration_hours FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.id = ? AND t.status = "pending" FOR UPDATE');
    $stmt->execute([$transaction_id]);
    $transaction = $stmt->fetch();

    if (!$transaction) {
        $pdo->rollBack();
        die('Transaction not found or is not pending.');
    }

    $stmt = $pdo->prepare('UPDATE transactions SET status = "paid", payment_method = "manual", transaction_reference = ? WHERE id = ?');
    $admin_username = 'admin'; // In a real app, get from $_SESSION
    $stmt->execute(['manual_by_' . $admin_username, $transaction_id]);

    $expires_at = date('Y-m-d H:i:s', time() + ($transaction['duration_hours'] * 3600));
    $stmt = $pdo->prepare('INSERT INTO subscriptions (transaction_id, mac_address, expires_at, is_active) VALUES (?, ?, ?, 1)');
    $stmt->execute([$transaction_id, $transaction['mac_address'], $expires_at]);

    $activation_success = activateDeviceOnRouter($transaction['mac_address'], $transaction['duration_hours']);

    if (!$activation_success) {
        throw new Exception('Failed to activate device on the router.');
    }

    $pdo->commit();

    // Redirect back to the transactions page with a success message
    if (isset($_SESSION['admin_id'])) {
        header('Location: admin/transactions.php?status=paid&marked_success=1');
        exit;
    } else {
        echo 'Transaction marked as paid successfully.';
    }

} catch (Exception $e) {
    $pdo->rollBack();
    error_log('Manual marking failed for transaction ' . $transaction_id . ': ' . $e->getMessage());
    die('An error occurred: ' . $e->getMessage());
}
