<?php
require_once '../includes/config.php';
require_once '../includes/helpers.php';
require_once 'layout/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrfToken($_POST['csrf_token'])) {
        die('Invalid CSRF token');
    }

    $name = $_POST['name'];
    $device_id = bin2hex(random_bytes(16));
    $secret_token = bin2hex(random_bytes(32));

    $stmt = $pdo->prepare('INSERT INTO devices (name, device_id, secret_token) VALUES (?, ?, ?)');
    $stmt->execute([$name, $device_id, $secret_token]);

    header('Location: devices.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM devices ORDER BY id DESC');
$devices = $stmt->fetchAll();

$csrf_token = generateCsrfToken();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Devices</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Add New Device</h2>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Name</label>
                <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded-lg" required>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-lg">Add Device</button>
        </form>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Registered Devices</h2>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-2">Name</th>
                    <th class="text-left py-2">Device ID</th>
                    <th class="text-left py-2">Secret Token</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($devices as $device): ?>
                    <tr>
                        <td class="py-2"><?php echo escape($device['name']); ?></td>
                        <td class="py-2"><?php echo escape($device['device_id']); ?></td>
                        <td class="py-2"><?php echo escape($device['secret_token']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>
