<?php
header('Content-Type: application/json');

require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'includes/hotspot.php';

// Ensure this is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
    exit;
}

// Get POST data
$params = $_POST;
$required_params = ['device_id', 'session_id', 'mac', 'signature'];

foreach ($required_params as $param) {
    if (!isset($params[$param])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => "Bad Request: Missing parameter '{$param}'"]);
        exit;
    }
}

// --- Signature Verification ---
$stmt = $pdo->prepare('SELECT secret_token FROM devices WHERE device_id = ?');
$stmt->execute([$params['device_id']]);
$device = $stmt->fetch();

if (!$device) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden: Invalid device_id']);
    exit;
}

if (!verifyDeviceSignature($params, $device['secret_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden: Invalid signature']);
    exit;
}

// --- Deactivation Logic ---
try {
    // This endpoint would typically be called by a cron job that checks for expired subscriptions.
    $success = deactivateDeviceOnRouter($params['mac']);

    if ($success) {
        // Mark the corresponding subscription as inactive in the DB
        $stmt = $pdo->prepare('UPDATE subscriptions SET is_active = 0 WHERE mac_address = ? AND is_active = 1');
        $stmt->execute([$params['mac']]);

        echo json_encode(['status' => 'success', 'message' => 'Device deactivated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to deactivate device on router']);
    }

} catch (Exception $e) {
    http_response_code(500);
    error_log('Device deactivation failed: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Internal Server Error']);
}
