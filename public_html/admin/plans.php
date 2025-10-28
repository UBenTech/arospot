<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

$stmt = $pdo->query('SELECT * FROM plans ORDER BY id DESC');
$plans = $stmt->fetchAll();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Plans</h1>
    <a href="plan_edit.php" class="bg-blue-500 text-white py-2 px-4 rounded-lg">Add New Plan</a>
</div>

<div class="bg-white p-6 rounded-lg shadow-md">
    <table class="w-full">
        <thead>
            <tr>
                <th class="text-left py-2">Name</th>
                <th class="text-left py-2">Price</th>
                <th class="text-left py-2">Duration (Hours)</th>
                <th class="text-left py-2">Status</th>
                <th class="text-left py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($plans as $plan): ?>
                <tr>
                    <td class="py-2"><?php echo escape($plan['name']); ?></td>
                    <td class="py-2">Ksh <?php echo number_format($plan['price'], 2); ?></td>
                    <td class="py-2"><?php echo $plan['duration_hours']; ?></td>
                    <td class="py-2"><?php echo $plan['is_active'] ? 'Active' : 'Inactive'; ?></td>
                    <td class="py-2">
                        <a href="plan_edit.php?id=<?php echo $plan['id']; ?>" class="text-blue-500">Edit</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'layout/footer.php'; ?>
