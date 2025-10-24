<?php

// scripts/cron-send-reminders.php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Session;
use App\Models\User;
use App\Services\SmsService;
use App\Support\DB;

// Find sessions ending between 59 and 61 minutes from now
$stmt = DB::getInstance()->prepare(
    "SELECT s.*, u.phone FROM sessions s
     JOIN users u ON s.user_id = u.id
     WHERE s.status = 'active'
     AND s.end_at BETWEEN NOW() + INTERVAL 59 MINUTE AND NOW() + INTERVAL 61 MINUTE"
);
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_CLASS, Session::class);

if (empty($sessions)) {
    echo "No sessions found for reminder.\n";
    exit;
}

$smsService = new SmsService();

foreach ($sessions as $session) {
    $user = User::find($session->user_id);
    if ($user) {
        $message = "Heads up! Your Wi-Fi plan is expiring in approximately one hour.";
        $success = $smsService->send($user->phone, $message);

        if ($success) {
            echo "Sent reminder to {$user->phone}\n";
            // Optional: Log the reminder to a table to prevent re-sending
        } else {
            echo "Failed to send reminder to {$user->phone}\n";
        }
    }
}
