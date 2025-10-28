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
$required_params = ['device_id', 'session_id', 'mac', 'duration_hours', 'signature'];

foreach ($required_params as $param) {
    if (!isset($params[$param])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => "Bad Request: Missing parameter '{$param}'"]);
        exit;
    }
}

// --- Signature Verification ---
// 1. Fetch the device from the database
$stmt = $pdo->prepare('SELECT secret_token FROM devices WHERE device_id = ?');
$stmt->execute([$params['device_id']]);
$device = $stmt->fetch();

if (!$device) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden: Invalid device_id']);
    exit;
}

// 2. Verify the signature
if (!verifyDeviceSignature($params, $device['secret_token'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Forbidden: Invalid signature']);
    exit;
}

// --- Activation Logic ---
try {
    // Note: This endpoint is a simplified example. A real-world scenario would
    // typically be called from the payment callback itself. This endpoint is
    // provided for direct router integration if needed.

    $success = activateDeviceOnRouter($params['mac'], $params['duration_hours']);

    if ($success) {
        // Optionally, log this activation call
        // file_put_contents('device_api.log', "Activated: " . print_r($params, true), FILE_APPEND);
        echo json_encode(['status' => 'success', 'message' => 'Device activated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to activate device on router']);
    }

} catch (Exception $e) {
    http_response_code(500);
    error_log('Device activation failed: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'message' => 'Internal Server Error']);
}
