<!-- Metric Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    <div class="bg-white p-6 rounded-lg shadow-md" data-aos="fade-up">
        <h3 class="text-gray-500 text-sm font-medium">Today's Revenue</h3>
        <p class="text-3xl font-bold text-blue-600"><?= $stats['todayRevenue'] ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="100">
        <h3 class="text-gray-500 text-sm font-medium">Active Sessions</h3>
        <p class="text-3xl font-bold text-blue-600"><?= $stats['activeSessions'] ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="200">
        <h3 class="text-gray-500 text-sm font-medium">New Users</h3>
        <p class="text-3xl font-bold text-blue-600"><?= $stats['newUsers'] ?></p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="300">
        <h3 class="text-gray-500 text-sm font-medium">Failed Payments</h3>
        <p class="text-3xl font-bold text-red-500"><?= $stats['failedPayments'] ?></p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-6">
    <div class="lg:col-span-3 bg-white p-6 rounded-lg shadow-md" data-aos="fade-up">
        <h3 class="font-semibold mb-4">Revenue (Last 30 Days)</h3>
        <canvas id="revenueChart"></canvas>
    </div>
    <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="100">
        <h3 class="font-semibold mb-4">Top Plans</h3>
        <canvas id="topPlansChart"></canvas>
    </div>
</div>

<!-- Recent Payments Table -->
<div class="bg-white p-6 rounded-lg shadow-md" data-aos="fade-up">
    <h3 class="font-semibold mb-4">Recent Payments</h3>
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">User</th>
                <th class="pb-2">Plan</th>
                <th class="pb-2">Amount</th>
                <th class="pb-2">Status</th>
                <th class="pb-2">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <!-- Dummy Data -->
            <tr><td class="py-2">0700123456</td><td>1 Hour</td><td>UGX 2,000</td><td><span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Confirmed</span></td><td>Just now</td></tr>
            <tr><td class="py-2">0711987654</td><td>24 Hours</td><td>UGX 5,000</td><td><span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Confirmed</span></td><td>10 mins ago</td></tr>
            <tr><td class="py-2">0755112233</td><td>1 Hour</td><td>UGX 2,000</td><td><span class="bg-red-100 text-red-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Failed</span></td><td>30 mins ago</td></tr>
        </tbody>
    </table>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($charts['revenueLast30Days']['labels']) ?>,
            datasets: [{
                label: 'Revenue',
                data: <?= json_encode($charts['revenueLast30Days']['data']) ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });

    // Top Plans Chart
    new Chart(document.getElementById('topPlansChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($charts['topPlans']['labels']) ?>,
            datasets: [{
                label: 'Top Plans',
                data: <?= json_encode($charts['topPlans']['data']) ?>,
                backgroundColor: ['rgba(59, 130, 246, 0.7)', 'rgba(37, 99, 235, 0.7)', 'rgba(29, 78, 216, 0.7)'],
            }]
        }
    });
});
</script>
