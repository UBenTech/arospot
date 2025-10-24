<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Generate Vouchers</h2>
    <form action="/admin/vouchers" method="POST">
        <?= App\Support\CSRF::input() ?>
        <div class="mb-4">
            <label for="plan_id" class="block text-sm font-medium text-gray-700">Plan</label>
            <select id="plan_id" name="plan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <!-- Populate with plans from DB -->
            </select>
        </div>
        <div class="mb-4">
            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition">Generate</button>
    </form>
</div>
