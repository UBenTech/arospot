<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Edit Plan: <?= htmlspecialchars($plan->name) ?></h2>
    <form action="/admin/plans/<?= $plan->id ?>" method="POST">
        <?= App\Support\CSRF::input() ?>
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= htmlspecialchars($plan->name) ?>" required>
        </div>
        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
            <select id="type" name="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="time" <?= $plan->type === 'time' ? 'selected' : '' ?>>Time</option>
                <option value="data" <?= $plan->type === 'data' ? 'selected' : '' ?>>Data</option>
                <option value="subscription" <?= $plan->type === 'subscription' ? 'selected' : '' ?>>Subscription</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="duration_minutes" class="block text-sm font-medium text-gray-700">Duration (Minutes)</label>
            <input type="number" id="duration_minutes" name="duration_minutes" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= $plan->duration_minutes ?>">
        </div>
        <div class="mb-4">
            <label for="data_mb" class="block text-sm font-medium text-gray-700">Data (MB)</label>
            <input type="number" id="data_mb" name="data_mb" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= $plan->data_mb ?>">
        </div>
        <div class="mb-4">
            <label for="price_cents" class="block text-sm font-medium text-gray-700">Price (Cents)</label>
            <input type="number" id="price_cents" name="price_cents" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" value="<?= $plan->price_cents ?>" required>
        </div>
        <div class="mb-4">
            <label for="is_active" class="block text-sm font-medium text-gray-700">Status</label>
            <select id="is_active" name="is_active" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="1" <?= $plan->is_active == 1 ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= $plan->is_active == 0 ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">Update Plan</button>
    </form>
</div>
