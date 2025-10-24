<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Wi-Fi Plans</h2>
        <a href="/admin/plans/create" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">Add Plan</a>
    </div>
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">Name</th>
                <th class="pb-2">Type</th>
                <th class="pb-2">Price</th>
                <th class="pb-2">Duration / Data</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($plans as $plan): ?>
            <tr>
                <td class="py-2"><?= htmlspecialchars($plan->name) ?></td>
                <td><?= htmlspecialchars($plan->type) ?></td>
                <td><?= htmlspecialchars($plan->currency) ?> <?= number_format($plan->price_cents / 100, 2) ?></td>
                <td>
                    <?php if ($plan->duration_minutes): ?>
                        <?= $plan->duration_minutes ?> mins
                    <?php elseif ($plan->data_mb): ?>
                        <?= $plan->data_mb ?> MB
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($plan->is_active): ?>
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Active</span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Inactive</span>
                    <?php endif; ?>
                </td>
                <td class="space-x-2">
                    <a href="/admin/plans/<?= $plan->id ?>/edit" class="text-blue-500 hover:underline">Edit</a>
                    <form action="/admin/plans/<?= $plan->id ?>/delete" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        <?= App\Support\CSRF::input() ?>
                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
