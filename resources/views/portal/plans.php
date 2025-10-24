<div class="min-h-screen bg-gray-50">
    <nav class="p-4 bg-blue-600 text-white flex justify-between items-center">
        <a href="/" class="text-2xl font-bold">WiFi Billing</a>
        <div>
            <a href="/status" class="font-semibold py-2 px-4 rounded-full hover:bg-blue-700 transition">Check Status</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold text-center mb-8" data-aos="fade-down">Choose Your Plan</h2>

        <div x-data="{ phone: '', planId: null }" class="max-w-3xl mx-auto">
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($plans as $plan): ?>
                    <div data-aos="fade-up" data-aos-delay="<?= $plan->id * 100 ?>"
                         @click="planId = <?= $plan->id ?>"
                         :class="{ 'ring-2 ring-blue-500 scale-105': planId === <?= $plan->id ?> }"
                         class="bg-white rounded-lg shadow-lg p-6 text-center cursor-pointer hover:shadow-xl transition transform hover:-translate-y-1">
                        <h3 class="text-xl font-bold mb-2"><?= htmlspecialchars($plan->name) ?></h3>
                        <p class="text-4xl font-extrabold text-blue-600 mb-4">
                            <?= number_format($plan->price_cents / 100, 2) ?>
                            <span class="text-lg font-medium text-gray-500"><?= htmlspecialchars($plan->currency) ?></span>
                        </p>
                        <ul class="text-gray-600">
                            <?php if ($plan->type === 'time' && $plan->duration_minutes): ?>
                                <li><?= $plan->duration_minutes / 60 ?> Hours</li>
                            <?php elseif ($plan->type === 'data' && $plan->data_mb): ?>
                                <li><?= $plan->data_mb / 1024 ?> GB Data</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

            <div x-show="planId" class="mt-8 p-6 bg-white rounded-lg shadow-lg" x-transition>
                <form action="/pay" method="POST">
                    <h3 class="text-xl font-bold text-center mb-4">Enter Your Phone Number to Pay</h3>
                    <input type="hidden" name="plan_id" :value="planId">
                    <div class="flex justify-center">
                        <input type="tel" name="phone" x-model="phone" class="w-full max-w-sm border-gray-300 rounded-l-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., 07XXXXXXXX" required>
                        <button type="submit" class="bg-blue-600 text-white font-bold py-2 px-6 rounded-r-md hover:bg-blue-700 transition">Proceed to Pay</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
