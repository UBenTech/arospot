<?php
// This script should be run by a cron job every 5 minutes.
// Example: */5 * * * * /usr/bin/php /path/to/your/project/public_html/cron/expire_subscriptions.php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/hotspot.php';

// Find active subscriptions that have expired.
$stmt = $pdo->query('SELECT * FROM subscriptions WHERE is_active = 1 AND expires_at <= NOW()');
$expired_subscriptions = $stmt->fetchAll();

if (empty($expired_subscriptions)) {
    echo "No expired subscriptions found.\n";
    exit;
}

echo "Found " . count($expired_subscriptions) . " expired subscriptions to process.\n";

foreach ($expired_subscriptions as $subscription) {
    echo "Processing MAC: " . $subscription['mac_address'] . "\n";

    // 1. Deactivate the device on the router
    $deactivation_success = deactivateDeviceOnRouter($subscription['mac_address']);

    if ($deactivation_success) {
        // 2. Mark the subscription as inactive in the database
        $update_stmt = $pdo->prepare('UPDATE subscriptions SET is_active = 0 WHERE id = ?');
        $update_stmt->execute([$subscription['id']]);
        echo " -> Successfully deactivated and marked as inactive.\n";
    } else {
        // Log the failure so an admin can investigate.
        error_log("Failed to deactivate expired MAC address on router: " . $subscription['mac_address']);
        echo " -> FAILED to deactivate on router.\n";
    }
}

echo "Cron job finished.\n";
