<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Edit User: <?= htmlspecialchars($user->name) ?></h2>
    <form action="/admin/users/<?= $user->id ?>" method="POST">
        <?= App\Support\CSRF::input() ?>
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= htmlspecialchars($user->name) ?>" required>
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="text" id="phone" name="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= htmlspecialchars($user->phone) ?>" required>
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input type="email" id="email" name="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= htmlspecialchars($user->email) ?>">
        </div>
        <div class="mb-4">
            <label for="password" class="block text-sm font-medium text-gray-700">New Password (leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="mb-4">
            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
            <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="user" <?= $user->role === 'user' ? 'selected' : '' ?>>User</option>
                <option value="agent" <?= $user->role === 'agent' ? 'selected' : '' ?>>Agent</option>
                <option value="support" <?= $user->role === 'support' ? 'selected' : '' ?>>Support</option>
                <option value="billing" <?= $user->role === 'billing' ? 'selected' : '' ?>>Billing</option>
                <option value="network_admin" <?= $user->role === 'network_admin' ? 'selected' : '' ?>>Network Admin</option>
                <option value="super_admin" <?= $user->role === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="1" <?= $user->status == 1 ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= $user->status == 0 ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">Update User</button>
    </form>
</div>
