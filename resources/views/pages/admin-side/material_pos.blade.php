<x-app-layout>
    <div class="sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="flex h-screen border border-red-900">
            <div class="w-full pt-16 ">
                <div class="flex justify-end px-4 pt-5 md-4">
                    <div class="max-w-md mb-5">
                        <input type="text" id="material-search" placeholder="🔍 Search materials..."
                            class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-green-400 focus:outline-none"
                            oninput="filterMaterials()">
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-3 lg:grid-cols-5 xl:grid-cols-5" id="material-grid">
                    @foreach ($materials as $material)
                        <div onclick="addToCart({{ $material->id }})"
                            data-name="{{ strtolower($material->material_name) }}"
                            data-description="{{ strtolower($material->description) }}"
                            class="group cursor-pointer p-3 transition bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-lg hover:scale-[1.02] duration-150 ease-in-out">

                            <div class="relative w-full overflow-hidden rounded-md h-28">
                                <img src="{{ asset('storage/' . $material->image_path) }}" alt="Material"
                                    class="object-cover w-full h-full transition-transform duration-200 group-hover:scale-105">
                            </div>

                            <div class="mt-3 space-y-1">
                                <h4 class="text-sm font-semibold text-green-800 truncate">
                                    <center> {{ ucwords($material->material_name) }}</center>
                                </h4>

                                {{-- <p class="text-xs text-gray-500 truncate">{{ ucfirst($material->description) }}</p>
                            --}}
                                <div class="flex items-center justify-between">
                                    <p class="text-base font-bold text-gray-800">
                                        ₱ {{ number_format($material->price, 2) }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ number_format($material->quantity) }} {{ ucfirst($material->units) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="no-results" class="hidden p-6 font-semibold text-center text-gray-500" role="alert"
                    aria-live="assertive">
                    <div class="flex flex-col items-center justify-center pt-16 text-center">
                        <div class="p-4 bg-gray-100 rounded-full shadow-md">
                            <svg class="w-8 h-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-700">No materials found</h3>
                        <p class="mt-2 text-sm text-gray-500 max-w-md">
                            We couldn’t find any materials that match your search.
                        </p>
                    </div>
                </div>
            </div>
            <div class="relative border w-[300px]">
                <div class="absolute flex flex-col w-full h-full pt-10 mt-5 overflow-y-auto bg-white">
                    <div class="px-5 pt-4 pb-3 border-b">
                        <h3 class="flex items-center gap-2 text-xl font-bold text-green-700">
                            🛒 Cart
                        </h3>
                    </div>

                    <div id="cart-items" class="flex-1 px-5 py-3 space-y-4 overflow-y-auto">
                    </div>
                    <div class="px-5 pt-3 pb-5 mt-auto mb-5 bg-white border-t">
                        <div class="flex items-center justify-between mb-3 text-lg font-semibold text-gray-800">
                            <span>Total:</span>
                            <span id="cart-total" class="text-green-700">₱ 0.00</span>
                        </div>
                        <form id="checkout-form" action="/checkout" method="POST">
                            @csrf
                            <input type="hidden" name="cart" id="cart-data">
                            <button type="submit"
                                class="w-full px-4 py-3 text-sm font-medium text-white transition bg-green-600 rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                                ✅ Checkout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @if (isset($order))
        <div id="receiptModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div class="bg-white w-[80mm] max-h-screen overflow-y-auto p-4">
                <div id="receiptContent" class="font-mono text-xs leading-tight print:w-[80mm] print:m-0 print:p-0">
                    <header class="text-center mb-2 border-b border-gray-700 pb-2">
                        <h1 class="font-serif text-lg font-bold">Yalongs Gown Creation</h1>
                        <h2 class="text-[12px] font-medium">Official Receipt #{{ $order->id }}</h2>
                        <p class="text-[10px]">Date: {{ $order->created_at->format('d M Y, H:i') }}</p>
                        <p class="text-[10px]">Status: <span class="capitalize">{{ $order->status }}</span></p>
                    </header>
                    <table class="w-full text-[10px] border-collapse mb-2">
                        <thead>
                            <tr class="border-b border-black">
                                <th class="text-left py-1">Item</th>
                                <th class="text-center py-1">Qty/Unit</th>
                                <th class="text-right py-1">Price</th>
                                <th class="text-right py-1">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->materials as $item)
                                <tr class="border-b border-dashed border-gray-400">
                                    <td>{{ Str::limit($item->material->material_name ?? 'N/A', 22) }}</td>
                                    <td class="text-center">{{ $item->quantity }} {{ $item->material->units }}</td>
                                    <td class="text-right">₱{{ number_format($item->price, 2) }}</td>
                                    <td class="text-right">₱{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-black font-bold">
                                <td colspan="3" class="text-right pt-1">Total</td>
                                <td class="text-right pt-1">₱{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="text-center my-2">
                        <center> <svg id="barcode"></svg></center>
                    </div>
                    <footer class="text-center text-[10px] border-t border-gray-700 pt-2 mt-2">
                        <p>Thank you for your purchase!</p>
                        <p>Please visit us again!</p>
                        <p class="text-[9px] text-gray-600 mt-1">Yalongs Gown Creation | {{ Auth::user()->branch }}</p>
                        <p class="text-[9px] text-gray-600">Contact: {{ Auth::user()->phone_number }} | yalongsgowncreation@example.com</p>
                    </footer>
                </div>
                <div class="flex justify-between mt-3 no-print">
                    <button onclick="window.print()" class="bg-green-600 text-white px-3 py-1 rounded">Print</button>
                    <button onclick="closeReceipt()" class="bg-gray-300 px-3 py-1 rounded">Close</button>
                </div>
            </div>
        </div>
    @endif
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }

            #receiptModal,
            #receiptModal * {
                visibility: visible !important;
            }

            #receiptModal {
                position: absolute !important;
                left: 0;
                top: 0;
                width: 80mm !important;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script>
        @if (isset($order))
            window.onload = function() {
                JsBarcode("#barcode", "{{ $order->id }}", {
                    format: "CODE128",
                    width: 1.5,
                    height: 40,
                    displayValue: true,
                    fontSize: 10,
                    margin: 0
                });
            }
            window.onafterprint = function() {
                document.getElementById('receiptModal').style.display = 'none';
            };

            function closeReceipt() {
                document.getElementById('receiptModal').style.display = 'none';
            }
        @endif
    </script>
    <script>
        let cart = [];
        const materials = @json($materials);

        function addToCart(id) {
            const item = materials.find(m => m.id === id);
            const existing = cart.find(i => i.id === id);

            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    ...item,
                    qty: 1
                });
            }

            renderCart();
        }

        function changeQty(id, change) {
            const item = cart.find(i => i.id === id);
            if (!item) return;

            item.qty += change;

            if (item.qty <= 0) {
                cart = cart.filter(i => i.id !== id);
            }

            renderCart();
        }

        // Remove item from cart
        function removeItem(id) {
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function renderCart() {
            const cartList = document.getElementById('cart-items');
            const totalDisplay = document.getElementById('cart-total');

            cartList.innerHTML = '';
            let total = 0;

            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;

                cartList.innerHTML += `
                    <div class="flex items-center justify-between pb-2 border-b border-gray-200">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 text-sm truncate">${item.material_name}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <button onclick="changeQty(${item.id}, -1)"
                                    class="w-6 h-6 bg-red-100 text-red-600 rounded hover:bg-red-200 transition-colors flex items-center justify-center text-sm font-bold">-</button>
                                <span class="min-w-[24px] text-center font-medium">${item.qty}</span>
                                <button onclick="changeQty(${item.id}, 1)"
                                    class="w-6 h-6 bg-green-100 text-green-600 rounded hover:bg-green-200 transition-colors flex items-center justify-center text-sm font-bold">+</button>
                            </div>
                        </div>
                        <div class="text-right ml-2">
                            <p class="font-medium text-gray-700">₱${itemTotal.toFixed(2)}</p>
                            <button onclick="removeItem(${item.id})"
                                class="text-xs text-red-500 hover:text-red-700 hover:underline transition-colors">Remove</button>
                        </div>
                    </div>
                `;
            });

            totalDisplay.innerText = `₱ ${total.toFixed(2)}`;
            document.getElementById('cart-data').value = JSON.stringify(cart);
        }
        function filterMaterials() {
            const query = document.getElementById('material-search').value.toLowerCase();
            const items = document.querySelectorAll('#material-grid > div');
            let visibleCount = 0;

            items.forEach(item => {
                const name = item.dataset.name.toLowerCase();
                const description = item.dataset.description.toLowerCase();

                if (name.includes(query) || description.includes(query)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            const noResults = document.getElementById('no-results');
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
