<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Active Sessions</h2>
    <table class="w-full text-left">
        <thead>
            <tr class="text-gray-500 text-sm">
                <th class="pb-2">User Phone</th>
                <th class="pb-2">Plan</th>
                <th class="pb-2">IP Address</th>
                <th class="pb-2">MAC Address</th>
                <th class="pb-2">Expires In</th>
                <th class="pb-2">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            <!-- Dummy Data -->
            <tr>
                <td class="py-2">0700123456</td>
                <td>1 Hour</td>
                <td>192.168.1.100</td>
                <td>00:1A:2B:3C:4D:5E</td>
                <td>50 mins</td>
                <td>
                    <form action="/admin/sessions/1/disconnect" method="POST" onsubmit="return confirm('Are you sure you want to disconnect this user?');">
                        <?= App\Support\CSRF::input() ?>
                        <button type="submit" class="text-red-500 hover:underline">Disconnect</button>
                    </form>
                </td>
            </tr>
        </tbody>
    </table>
</div>
