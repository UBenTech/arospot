<?php
require_once 'includes/config.php';
require_once 'includes/helpers.php';

$mac_address = $_GET['mac'] ?? '';
if (!$mac_address) {
    // A default or error MAC can be used for direct access, or die.
    // For this example, we'll use a test MAC if none is provided.
    $mac_address = '00:11:22:33:44:55'; // for testing
    // die('MAC address is required.');
}

// Fetch active plans from the database
$stmt = $pdo->query('SELECT * FROM plans WHERE is_active = 1 ORDER BY price ASC');
$plans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arospot Wi-Fi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f8ff; /* Light sky blue background */
        }
        .plan-card {
            transition: transform 0.2s;
        }
        .plan-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-sky-50">
    <div class="container mx-auto max-w-4xl mt-10 p-6">
        <header class="text-center mb-10">
            <h1 class="text-5xl font-bold text-sky-800">Arospot Wi-Fi</h1>
            <p class="text-xl text-gray-600 mt-2">Welcome! Please select a plan to get connected.</p>
        </header>

        <main>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php if (empty($plans)): ?>
                    <p class="text-center col-span-3">No plans available at the moment. Please check back later.</p>
                <?php else: ?>
                    <?php foreach ($plans as $plan): ?>
                    <div class="plan-card bg-white p-8 rounded-lg shadow-lg border-t-4 border-sky-500 text-center">
                        <h2 class="text-2xl font-bold text-gray-800"><?php echo escape($plan['name']); ?></h2>
                        <p class="text-4xl font-bold text-sky-700 my-4">
                            Ksh <?php echo number_format($plan['price'], 2); ?>
                        </p>
                        <p class="text-gray-600 mb-6">For <?php echo $plan['duration_hours']; ?> Hour(s)</p>
                        <form action="payment_init.php" method="POST">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                            <input type="hidden" name="mac_address" value="<?php echo escape($mac_address); ?>">
                            <button type="submit" class="w-full bg-sky-600 text-white py-3 rounded-lg font-semibold hover:bg-sky-700 transition duration-300">
                                Choose Plan
                            </button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>

        <footer class="text-center mt-12 text-gray-500">
            <p>&copy; <?php echo date('Y'); ?> Arospot Wi-Fi. All Rights Reserved.</p>
        </footer>
    </div>
</body>
</html>
