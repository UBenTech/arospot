<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold">Users</h2>
        <a href="/admin/users/create" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">Add User</a>
    </div>
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">Name</th>
                <th class="pb-2">Phone</th>
                <th class="pb-2">Role</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Joined</th>
                <th class="pb-2">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <?php foreach ($users as $user): ?>
            <tr>
                <td class="py-2"><?= htmlspecialchars($user->name) ?></td>
                <td><?= htmlspecialchars($user->phone) ?></td>
                <td><?= htmlspecialchars($user->role) ?></td>
                <td>
                    <?php if ($user->status): ?>
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Active</span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Inactive</span>
                    <?php endif; ?>
                </td>
                <td><?= date('Y-m-d', strtotime($user->created_at)) ?></td>
                <td class="space-x-2">
                    <a href="/admin/users/<?= $user->id ?>/edit" class="text-blue-500 hover:underline">Edit</a>
                    <form action="/admin/users/<?= $user->id ?>/delete" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        <?= App\Support\CSRF::input() ?>
                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
