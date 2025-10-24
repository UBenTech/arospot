<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?> - WiFi Billing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen bg-gray-200">
    <!-- Sidebar -->
    <div class="w-64 bg-gray-800 text-white p-4 space-y-4">
        <h1 class="text-2xl font-bold">WiFi Admin</h1>
        <nav class="space-y-2">
            <a href="/admin" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Dashboard</a>
            <a href="/admin/users" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Users</a>
            <a href="/admin/plans" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Plans</a>
            <a href="/admin/payments" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Payments</a>
            <a href="/admin/sessions" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Sessions</a>
            <a href="/admin/vouchers" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Vouchers</a>
            <a href="/admin/agents" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Agents</a>
            <a href="/admin/reports/revenue" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Revenue Reports</a>
            <a href="/admin/reports/traffic" class="flex items-center space-x-2 py-2 px-4 rounded hover:bg-gray-700">Traffic Reports</a>
        </nav>
    </div>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800"><?= $title ?? 'Dashboard' ?></h2>
            <a href="/logout" class="text-sm text-gray-600 hover:text-blue-500">Logout</a>
        </header>
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            <div class="container mx-auto px-4">
                <?= $content ?>
            </div>
        </main>
    </div>
</div>

<script>
    AOS.init({ duration: 600, once: true });
</script>

</body>
</html>
