<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

$filter_status = $_GET['status'] ?? '';
$where_clause = '';
$params = [];

if ($filter_status && in_array($filter_status, ['pending', 'paid', 'failed'])) {
    $where_clause = 'WHERE t.status = ?';
    $params[] = $filter_status;
}

$stmt = $pdo->prepare("SELECT t.*, p.name as plan_name FROM transactions t JOIN plans p ON t.plan_id = p.id $where_clause ORDER BY t.created_at DESC");
$stmt->execute($params);
$transactions = $stmt->fetchAll();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Transactions</h1>
    <form>
        <select name="status" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
            <option value="paid" <?php echo $filter_status === 'paid' ? 'selected' : ''; ?>>Paid</option>
            <option value="failed" <?php echo $filter_status === 'failed' ? 'selected' : ''; ?>>Failed</option>
        </select>
    </form>
</div>

<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="w-full">
        <thead>
            <tr>
                <th class="text-left py-2">Plan</th>
                <th class="text-left py-2">MAC Address</th>
                <th class="text-left py-2">Status</th>
                <th class="text-left py-2">Payment Method</th>
                <th class="text-left py-2">Date</th>
                <th class="text-left py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $transaction): ?>
                <tr>
                    <td class="py-2"><?php echo escape($transaction['plan_name']); ?></td>
                    <td class="py-2"><?php echo escape($transaction['mac_address']); ?></td>
                    <td class="py-2"><?php echo ucfirst($transaction['status']); ?></td>
                    <td class="py-2"><?php echo ucfirst(str_replace('_', ' ', $transaction['payment_method'])); ?></td>
                    <td class="py-2"><?php echo $transaction['created_at']; ?></td>
                    <td class="py-2">
                        <?php if ($transaction['status'] === 'pending'): ?>
                            <a href="../manual_mark_paid.php?id=<?php echo $transaction['id']; ?>" class="text-blue-500">Mark as Paid</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'layout/footer.php'; ?>
