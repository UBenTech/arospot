<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';

require_once 'layout/header.php';

$stmt = $pdo->query('SELECT COUNT(*) FROM subscriptions WHERE is_active = 1');
$active_subscriptions = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT SUM(price) FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.status = "paid" AND DATE(t.created_at) = CURDATE()');
$revenue_today = $stmt->fetchColumn();

$stmt = $pdo->query('SELECT COUNT(*) FROM transactions WHERE status = "pending"');
$pending_payments = $stmt->fetchColumn();
?>

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Active Subscriptions</h2>
        <p class="text-3xl"><?php echo $active_subscriptions; ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Revenue Today</h2>
        <p class="text-3xl"> Ksh <?php echo number_format($revenue_today, 2); ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Pending Payments</h2>
        <p class="text-3xl"><?php echo $pending_payments; ?></p>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
