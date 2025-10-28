<?php
// This script should be run by a cron job every 30 minutes.
// Example: */30 * * * * /usr/bin/php /path/to/your/project/public_html/cron/send_expiry_warnings.php

require_once __DIR__ . '/../includes/config.php';

// Find active subscriptions expiring within the next hour, for which a warning has not been sent.
// A real-world implementation would require an additional column, e.g., `warning_sent`, to avoid sending multiple warnings.
// For this example, we'll just find subscriptions expiring soon.

$warning_window_start = date('Y-m-d H:i:s', time() + 55 * 60); // 55 minutes from now
$warning_window_end = date('Y-m-d H:i:s', time() + 65 * 60);   // 65 minutes from now


$stmt = $pdo->prepare('
    SELECT mac_address, expires_at
    FROM subscriptions
    WHERE is_active = 1
    AND expires_at > NOW()
    AND expires_at BETWEEN ? AND ?
');
$stmt->execute([$warning_window_start, $warning_window_end]);
$subscriptions_to_warn = $stmt->fetchAll();

if (empty($subscriptions_to_warn)) {
    echo "No subscriptions found that need an expiry warning.\n";
    exit;
}

echo "Found " . count($subscriptions_to_warn) . " subscriptions to warn.\n";

foreach ($subscriptions_to_warn as $subscription) {
    $mac = $subscription['mac_address'];
    $expires = $subscription['expires_at'];

    // In a real application, you would integrate with an SMS or email gateway here.
    // For now, we'll log it to a file.
    $log_message = sprintf(
        "[%s] WARNING: Subscription for MAC %s is expiring at %s.\n",
        date('Y-m-d H:i:s'),
        $mac,
        $expires
    );
    file_put_contents(__DIR__ . '/../expiry_warnings.log', $log_message, FILE_APPEND);

    echo " -> Sent warning for MAC: $mac\n";
}

echo "Cron job finished.\n";
