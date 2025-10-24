<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Traffic Report</h2>

    <form method="GET" action="/admin/reports/traffic" class="flex items-center space-x-4 mb-4">
        <div>
            <label for="date" class="text-sm">Date</label>
            <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" class="border-gray-300 rounded-md shadow-sm">
        </div>
        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">Filter</button>
        <a href="?date=<?= htmlspecialchars($date) ?>&export=csv" class="bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700">Export CSV</a>
    </form>

    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">User Phone</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Start Time</th>
                <th class="pb-2">End Time</th>
                <th class="pb-2">IP Address</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($sessions as $session): ?>
            <tr>
                <td class="py-2"><?= htmlspecialchars($session['phone']) ?></td>
                <td><?= htmlspecialchars($session['status']) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($session['start_at'])) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($session['end_at'])) ?></td>
                <td><?= htmlspecialchars($session['ip_addr']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
