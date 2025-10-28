<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

$id = $_GET['id'] ?? null;
$plan = [
    'name' => '',
    'price' => '',
    'duration_hours' => '',
    'is_active' => 1,
];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM plans WHERE id = ?');
    $stmt->execute([$id]);
    $plan = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'])) {
        die('Invalid CSRF token');
    }

    $name = $_POST['name'];
    $price = $_POST['price'];
    $duration_hours = $_POST['duration_hours'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($id) {
        $stmt = $pdo->prepare('UPDATE plans SET name = ?, price = ?, duration_hours = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$name, $price, $duration_hours, $is_active, $id]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO plans (name, price, duration_hours, is_active) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $price, $duration_hours, $is_active]);
    }

    header('Location: plans.php');
    exit;
}

$csrf_token = generateCsrfToken();
?>

<h1 class="text-2xl font-bold mb-6"><?php echo $id ? 'Edit Plan' : 'Add New Plan'; ?></h1>

<div class="bg-white p-6 rounded-lg shadow-md">
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
        <div class="mb-4">
            <label for="name" class="block text-gray-700">Name</label>
            <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded-lg" value="<?php echo escape($plan['name']); ?>" required>
        </div>
        <div class="mb-4">
            <label for="price" class="block text-gray-700">Price</label>
            <input type="number" name="price" id="price" class="w-full px-3 py-2 border rounded-lg" value="<?php echo $plan['price']; ?>" required>
        </div>
        <div class="mb-4">
            <label for="duration_hours" class="block text-gray-700">Duration (Hours)</label>
            <input type="number" name="duration_hours" id="duration_hours" class="w-full px-3 py-2 border rounded-lg" value="<?php echo $plan['duration_hours']; ?>" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">
                <input type="checkbox" name="is_active" value="1" <?php echo $plan['is_active'] ? 'checked' : ''; ?>>
                Active
            </label>
        </div>
        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg">Save</button>
    </form>
</div>

<?php require_once 'layout/footer.php'; ?>
