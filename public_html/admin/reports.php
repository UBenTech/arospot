<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

// Revenue summaries
$revenue_today = $pdo->query('SELECT SUM(p.price) FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.status = "paid" AND DATE(t.created_at) = CURDATE()')->fetchColumn();
$revenue_7_days = $pdo->query('SELECT SUM(p.price) FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.status = "paid" AND t.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)')->fetchColumn();
$revenue_30_days = $pdo->query('SELECT SUM(p.price) FROM transactions t JOIN plans p ON t.plan_id = p.id WHERE t.status = "paid" AND t.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)')->fetchColumn();

// Active subscriptions
$active_subscriptions = $pdo->query('SELECT s.*, t.mac_address, p.name as plan_name FROM subscriptions s JOIN transactions t ON s.transaction_id = t.id JOIN plans p ON t.plan_id = p.id WHERE s.is_active = 1 ORDER BY s.expires_at ASC')->fetchAll();

// Expiring subscriptions (within the next 24 hours)
$expiring_subscriptions = $pdo->query('SELECT s.*, t.mac_address, p.name as plan_name FROM subscriptions s JOIN transactions t ON s.transaction_id = t.id JOIN plans p ON t.plan_id = p.id WHERE s.is_active = 1 AND s.expires_at <= DATE_ADD(NOW(), INTERVAL 1 DAY) ORDER BY s.expires_at ASC')->fetchAll();

// Plan popularity
$plan_popularity = $pdo->query('SELECT p.name, COUNT(t.id) as transaction_count FROM plans p JOIN transactions t ON p.id = t.plan_id WHERE t.status = "paid" GROUP BY p.name ORDER BY transaction_count DESC')->fetchAll();
?>

<h1 class="text-2xl font-bold mb-6">Reports</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Revenue Today</h2>
        <p class="text-3xl">Ksh <?php echo number_format($revenue_today, 2); ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Revenue (Last 7 Days)</h2>
        <p class="text-3xl">Ksh <?php echo number_format($revenue_7_days, 2); ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-2">Revenue (Last 30 Days)</h2>
        <p class="text-3xl">Ksh <?php echo number_format($revenue_30_days, 2); ?></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Active Subscriptions</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-2">MAC Address</th>
                    <th class="text-left py-2">Plan</th>
                    <th class="text-left py-2">Expires At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($active_subscriptions as $subscription): ?>
                    <tr>
                        <td class="py-2"><?php echo escape($subscription['mac_address']); ?></td>
                        <td class="py-2"><?php echo escape($subscription['plan_name']); ?></td>
                        <td class="py-2"><?php echo $subscription['expires_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Expiring Subscriptions (Next 24 Hours)</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-2">MAC Address</th>
                    <th class="text-left py-2">Plan</th>
                    <th class="text-left py-2">Expires At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expiring_subscriptions as $subscription): ?>
                    <tr>
                        <td class="py-2"><?php echo escape($subscription['mac_address']); ?></td>
                        <td class="py-2"><?php echo escape($subscription['plan_name']); ?></td>
                        <td class="py-2"><?php echo $subscription['expires_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md col-span-2">
        <h2 class="text-xl font-bold mb-4">Plan Popularity</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-2">Plan Name</th>
                    <th class="text-left py-2">Transactions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($plan_popularity as $plan): ?>
                    <tr>
                        <td class="py-2"><?php echo escape($plan['name']); ?></td>
                        <td class="py-2"><?php echo $plan['transaction_count']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
