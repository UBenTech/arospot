<?php
header('Content-Type: application/json');

require_once 'includes/config.php';
require_once 'includes/helpers.php';

$mac = $_GET['mac'] ?? null;

if (!$mac) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Bad Request: MAC address is required.']);
    exit;
}

// Check for an active subscription for the given MAC address
$stmt = $pdo->prepare('SELECT * FROM subscriptions WHERE mac_address = ? AND is_active = 1 AND expires_at > NOW()');
$stmt->execute([$mac]);
$subscription = $stmt->fetch();

if ($subscription) {
    echo json_encode([
        'status' => 'active',
        'expires_at' => $subscription['expires_at'],
        'message' => 'Subscription is active.'
    ]);
} else {
    echo json_encode([
        'status' => 'inactive',
        'message' => 'No active subscription found.'
    ]);
}
