<div class="min-h-screen bg-gray-50 flex items-center justify-center">
    <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8" data-aos="fade-up">
        <h2 class="text-2xl font-bold text-center text-blue-600 mb-6">Check Your Session Status</h2>
        <form action="/status" method="GET">
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your phone number" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-700 transition">Check Status</button>
        </form>

        <!-- Status display area -->
        <?php if (isset($session)): ?>
            <div class="mt-6 border-t pt-6" x-data="{ timeLeft: <?= strtotime($session->end_at) - time() ?> }" x-init="setInterval(() => { if(timeLeft > 0) timeLeft-- }, 1000)">
                <h3 class="text-lg font-semibold">Active Session Found</h3>
                <p><strong>Plan:</strong> <?= htmlspecialchars($plan->name) ?></p>
                <p><strong>Expires in:</strong>
                    <span x-text="`${Math.floor(timeLeft / 3600)}h ${Math.floor((timeLeft % 3600) / 60)}m ${timeLeft % 60}s`"></span>
                </p>
            </div>
        <?php elseif (isset($message)): ?>
            <p class="mt-4 text-center text-gray-600"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
    </div>
</div>
