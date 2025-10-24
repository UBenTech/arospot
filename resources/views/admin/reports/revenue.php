<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Revenue Report</h2>

    <form method="GET" action="/admin/reports/revenue" class="flex items-center space-x-4 mb-4">
        <div>
            <label for="start_date" class="text-sm">Start Date</label>
            <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>" class="border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label for="end_date" class="text-sm">End Date</label>
            <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>" class="border-gray-300 rounded-md shadow-sm">
        </div>
        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">Filter</button>
        <a href="?start_date=<?= htmlspecialchars($startDate) ?>&end_date=<?= htmlspecialchars($endDate) ?>&export=csv" class="bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700">Export CSV</a>
    </form>

    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">User Phone</th>
                <th class="pb-2">Amount</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($payments as $payment): ?>
            <tr>
                <td class="py-2"><?= htmlspecialchars($payment['phone']) ?></td>
                <td><?= htmlspecialchars($payment['currency']) ?> <?= number_format($payment['amount_cents'] / 100, 2) ?></td>
                <td><?= htmlspecialchars($payment['status']) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($payment['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
