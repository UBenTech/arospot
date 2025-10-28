<?php
require_once 'includes/config.php';
require_once 'includes/helpers.php';
require_once 'includes/payments_pesapal.php'; // Stub
require_once 'includes/payments_mm.php';     // Stub

$plan_id = null;
$mac_address = null;
$action = $_GET['action'] ?? '';

// Handle the initial POST from the landing page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_id = $_POST['plan_id'];
    $mac_address = $_POST['mac_address'];

    if (empty($plan_id) || empty($mac_address)) {
        die('Invalid request. Plan and MAC address are required.');
    }

    $stmt = $pdo->prepare('SELECT * FROM plans WHERE id = ? AND is_active = 1');
    $stmt->execute([$plan_id]);
    $plan = $stmt->fetch();

    if (!$plan) {
        die('The selected plan is not available.');
    }

// Handle the GET request to start the payment process
} elseif ($action === 'start') {
    $plan_id = $_GET['plan_id'];
    $mac_address = $_GET['mac_address'];
    $payment_method = $_GET['payment_method'];

    if (empty($plan_id) || empty($mac_address) || empty($payment_method)) {
        die('Invalid payment initiation request.');
    }

    // 1. Create a pending transaction
    $stmt = $pdo->prepare('INSERT INTO transactions (plan_id, mac_address, status, payment_method) VALUES (?, ?, ?, ?)');
    $stmt->execute([$plan_id, $mac_address, 'pending', $payment_method]);
    $transaction_id = $pdo->lastInsertId();

    // 2. Redirect to the appropriate gateway or show instructions
    switch ($payment_method) {
        case 'pesapal':
            $redirect_url = initiatePesapalPayment($transaction_id, $plan_id, $mac_address);
            header('Location: ' . $redirect_url);
            exit;
        case 'mobile_money':
            // Display M-Pesa or other mobile money instructions
            $page_title = 'Mobile Money Payment';
            $instructions = getMobileMoneyInstructions($transaction_id, $plan_id);
            break;
        case 'manual':
            $page_title = 'Manual Payment';
            $instructions = '<h2>Please Call Us</h2><p>To complete your payment, please call our support team at <strong>0700 000 000</strong> and provide them with your MAC address: <strong>' . escape($mac_address) . '</strong>.</p>';
            break;
        default:
            die('Invalid payment method selected.');
    }

} else {
    die('Invalid access method.');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment - Arospot Wi-Fi</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-sky-50">
    <div class="container mx-auto max-w-lg mt-10 p-6">
        <header class="text-center mb-8">
            <h1 class="text-4xl font-bold text-sky-800">
                <?php echo isset($page_title) ? $page_title : 'Confirm Your Plan'; ?>
            </h1>
        </header>

        <main class="bg-white p-8 rounded-lg shadow-lg">
            <?php if (isset($instructions)): ?>
                <div class="text-center text-gray-700">
                    <?php echo $instructions; ?>
                     <p class="mt-6">Your internet will be activated automatically once payment is confirmed.</p>
                    <a href="/" class="text-sky-600 mt-4 inline-block"> &larr; Back to plans</a>
                </div>
            <?php elseif (isset($plan)): ?>
                <div class="text-center mb-6">
                    <p class="text-lg text-gray-600">You have selected:</p>
                    <h2 class="text-3xl font-bold text-gray-800 mt-2"><?php echo escape($plan['name']); ?></h2>
                    <p class="text-5xl font-bold text-sky-700 my-4">Ksh <?php echo number_format($plan['price'], 2); ?></p>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-center text-gray-700 mb-4">Choose a Payment Method</h3>
                    <div class="space-y-4">
                        <a href="payment_init.php?action=start&plan_id=<?php echo $plan['id']; ?>&mac_address=<?php echo escape($mac_address); ?>&payment_method=pesapal" class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            Pay with Pesapal
                        </a>
                        <a href="payment_init.php?action=start&plan_id=<?php echo $plan['id']; ?>&mac_address=<?php echo escape($mac_address); ?>&payment_method=mobile_money" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition duration-300">
                            Pay with Mobile Money (M-Pesa)
                        </a>
                        <a href="payment_init.php?action=start&plan_id=<?php echo $plan['id']; ?>&mac_address=<?php echo escape($mac_address); ?>&payment_method=manual" class="block w-full text-center bg-gray-600 text-white py-3 rounded-lg font-semibold hover:bg-gray-700 transition duration-300">
                           Pay Manually (Call Us)
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <footer class="text-center mt-12 text-gray-500">
            <p>&copy; <?php echo date('Y'); ?> Arospot Wi-Fi. All Rights Reserved.</p>
        </footer>
    </div>
</body>
</html>
