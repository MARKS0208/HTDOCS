<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab] min-h-screen">
        <div class="p-1 pt-16">
            <div class="p-6 mb-6 border border-gray-300 rounded-lg shadow">
                <h2 class="text-2xl font-extrabold tracking-tight text-green-800 sm:text-3xl">
                    Transaction History
                </h2>
                <p class="text-sm text-gray-600 mt-2">
                    Monitor and analyze all POS and stock-related transactions.
                </p>
            </div>
            <div class="p-6 border border-gray-300 rounded-lg shadow">
                <div class="mb-4 flex flex-col sm:flex-row sm:justify-between sm:items-center">
                    <div>
                        <h3 class="text-xl font-semibold text-green-800">List of Transactions</h3>
                        <p class="text-sm text-gray-500">Detailed record of all purchases, sales, and stock usage.</p>
                    </div>
                </div>
                <div class="flex justify-end mb-2 mt-2">
                    <div class="mt-2 sm:mt-0 text-end">
                        <input type="text" id="searchInput" placeholder="Search Order ID"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400" />
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table id="transactionTable" class="min-w-full table-auto rounded-lg overflow-hidden text-sm bg-white">
                        <thead class="bg-green-600 text-white">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">#</th>
                                <th class="px-4 py-3 text-left font-semibold">Material Name</th>
                                <th class="px-4 py-3 text-center font-semibold">Quantity</th>
                                <th class="px-4 py-3 text-right font-semibold">Total Price</th>
                                <th class="px-4 py-3 text-left font-semibold">Transaction Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $orderId => $orderMaterials)
                                <tr class="bg-green-100 font-bold text-green-800">
                                    <td colspan="5" class="px-4 py-2">Order #{{ $orderId }}</td>
                                </tr>
                                @foreach ($orderMaterials as $index => $t)
                                    <tr class="border-b hover:bg-green-50">
                                        <td class="px-4 py-2">{{ $index + 1 }}</td>
                                        <td class="px-4 py-2">{{ $t->material->material_name ?? 'N/A' }}</td>
                                        <td class="px-4 py-2 text-center">{{ $t->quantity }}</td>
                                        <td class="px-4 py-2 text-right">₱{{ number_format($t->total, 2) }}</td>
                                        <td class="px-4 py-2">{{ $t->created_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#transactionTable tbody tr');

            let currentOrderRow = null;
            let showGroup = false;

            rows.forEach(row => {
                const isOrderRow = row.children.length === 1;

                if (isOrderRow) {
                    currentOrderRow = row;
                    const orderText = row.textContent.toLowerCase();
                    showGroup = orderText.includes(searchTerm);
                    row.style.display = showGroup ? '' : 'none';
                } else {
                    row.style.display = showGroup ? '' : 'none';
                }
            });
        });
    </script>
</x-app-layout>
