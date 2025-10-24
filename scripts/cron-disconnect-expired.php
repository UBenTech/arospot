<?php

// scripts/cron-disconnect-expired.php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\Session;
use App\Models\User;
use App\Services\RadiusService;
use App\Support\DB;
use App\Models\AdminAction;
use PDO;

// Find sessions that have expired but are still marked as active
$stmt = DB::getInstance()->prepare(
    "SELECT s.*, u.phone FROM sessions s
     JOIN users u ON s.user_id = u.id
     WHERE s.status = 'active' AND s.end_at <= NOW()"
);
$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_OBJ);

if (empty($sessions)) {
    echo "No expired sessions to disconnect.\n";
    exit;
}

$radiusService = new RadiusService();

foreach ($sessions as $session) {
    echo "Disconnecting user {$session->phone} (Session ID: {$session->radius_session_id})...";

    // Disconnect via RADIUS CoA
    $success = $radiusService->disconnect($session->phone, $session->ip_addr, $session->radius_session_id);

    if ($success) {
        // Update session status in the database
        $updateStmt = DB::getInstance()->prepare(
            "UPDATE sessions SET status = 'expired', disconnected_at = NOW() WHERE id = :id"
        );
        $updateStmt->execute(['id' => $session->id]);

        // Log the action
        $action = new AdminAction();
        $action->admin_id = 1; // Assuming a 'system' or 'cron' user with ID 1
        $action->action = 'cron.disconnect';
        $action->subject_type = 'session';
        $action->subject_id = $session->id;
        $action->save();

        echo " disconnected and status updated.\n";
    } else {
        echo " failed to disconnect via RADIUS.\n";
    }
}
