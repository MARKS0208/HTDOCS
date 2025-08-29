<x-app-layout>
    <div class="w-full pt-16 min-h-screen bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-4">
            <div class="max-w-7xl mx-auto ">
                <nav class="flex mb-4 text-sm px-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('dashboard.customer') }}"
                                class="inline-flex items-center text-green-600 hover:text-green-700 sm:text-xl font-medium">

                                Products
                            </a>
                        </li>

                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M7.05 4.05a.75.75 0 011.06 0L13 8.94a.75.75 0 010 1.06l-4.89 4.89a.75.75 0 11-1.06-1.06L11.44 10 7.05 5.61a.75.75 0 010-1.06z" />
                                </svg>
                                <a href="#"
                                    class="ml-1 text-green-600 hover:text-green-700  sm:text-xl font-medium">
                                    {{ \Illuminate\Support\Str::title($product->category->category_name) }}

                                </a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M7.05 4.05a.75.75 0 011.06 0L13 8.94a.75.75 0 010 1.06l-4.89 4.89a.75.75 0 11-1.06-1.06L11.44 10 7.05 5.61a.75.75 0 010-1.06z" />
                                </svg>
                                <span class="ml-1 text-green-600 sm:text-xl font-medium">
                                    Product Details
                                </span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <div
                    class="dark:bg-gray-800 rounded-md shadow-md overflow-hidden border border-gray-200 transition-transform">
                    <form action="{{ route('orders.store') }}" method="POST"
                        class="dark:bg-gray-800 rounded-md shadow-md overflow-hidden border border-gray-200 transition-transform">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="selected_size" id="selectedSizeInput-{{ $product->id }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-6">
                            <div>
                                <div onclick="showImageModal('{{ asset('storage/' . ($product->images->first()?->image_path ?? 'images/no-image.png')) }}')"
                                    class="cursor-pointer">
                                    @if ($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                            class="w-full h-64 sm:h-96 object-contain rounded-md"
                                            alt="{{ $product->product_name }}">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" class="w-full h-48 object-cover"
                                            alt="No Image">
                                    @endif
                                </div>
                            </div>
                            <div>
                                <div class="space-y-4">
                                    <h3
                                        class="text-2xl sm:text-4xl font-extrabold text-gray-800 text-center brand-font">
                                        {{ $product->product_name }}
                                    </h3>
                                    <div
                                        class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-center sm:text-left text-sm text-gray-600 border-y border-gray-200 py-2">
                                        <p><span class="font-semibold text-gray-800">Category:</span>
                                            {{ $product->category->category_name }}</p>
                                        <p><span class="font-semibold text-gray-800">Fabric:</span>
                                            {{ $product->fabric->fabric_name }}</p>
                                        <p><span class="font-semibold text-gray-800">Texture:</span>
                                            {{ $product->fabric->texture }}</p>
                                    </div>
                                    <div class="mt-3">
                                        <h4 class="text-base font-semibold text-gray-800 mb-1">📝 Description</h4>
                                        <p class="text-sm sm:text-base text-gray-700 leading-relaxed indent-4">
                                            {{ $product->description }}
                                        </p>
                                    </div>
                                </div>
                                @php
                                    $sizes = [
                                        'S' => $product->size_small,
                                        'M' => $product->size_medium,
                                        'L' => $product->size_large,
                                        'XL' => $product->size_extra_large,
                                    ];
                                @endphp
                                <div class="mb-4">
                                    <h4 class="text-sm sm:text-base font-semibold text-gray-800">Select Size:</h4>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-2"
                                        id="sizeSelector-{{ $product->id }}">
                                        @foreach ($sizes as $size => $stock)
                                            <label
                                                onclick="selectSize('{{ $product->id }}', '{{ $size }}', {{ $stock }})"
                                                class="size-option-{{ $product->id }} cursor-pointer border px-4 py-2 rounded-md bg-white hover:ring-2 hover:ring-green-400 transition-all"
                                                data-size="{{ $size }}">
                                                <div class="flex justify-between items-center">
                                                    <span>{{ $size }}</span>
                                                    <span class="text-xs text-gray-500 ml-2">{{ $stock }} in
                                                        stock</span>
                                                </div>
                                                <input type="radio" name="fake_size_radio" class="hidden">
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="mt-4 hidden mb-4" id="quantityWrapper-{{ $product->id }}">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Order Quantity:</label>
                                    <input type="number" name="quantity" id="quantityInput-{{ $product->id }}"
                                        value="1" min="1"
                                        class="w-32 px-4 py-2 rounded-md border border-gray-300 bg-white text-gray-800 shadow-sm">
                                </div>
                                <div class="flex justify-between items-center mt-4">
                                    <span class="text-lg sm:text-xl text-green-700 font-bold">
                                        ₱ {{ $product->price }}
                                    </span>

                                    <div class="flex gap-2">
                                        <button type="button" onclick="openAppointmentModal({{ $product->id }})"
                                            class="inline-flex items-center gap-2 text-sm sm:text-base font-medium bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-full shadow transition duration-200">
                                            <span>Book Fitting</span>
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                                            </svg>
                                        </button>
                                        <a href="{{ route('virtual.customer', $product->id) }}"
                                            class="inline-flex items-center gap-2 text-sm sm:text-base font-medium bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-full shadow transition duration-200">
                                            TRY ON
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M20 7.5L12 3 4 7.5M4 7.5v9l8 4.5 8-4.5v-9M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                                            </svg>
                                        </a>
                                        {{-- <button type="button" onclick="validateAndSubmit({{ $product->id }})"
                                            class="inline-flex items-center gap-2 text-sm sm:text-base font-medium bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2.5 rounded-full shadow transition duration-200">
                                            ORDER
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3h18l-1 9H4L3 3zm0 0L5 21h14l2-18H3z" />
                                            </svg>
                                        </button> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                @if ($relatedProducts->isNotEmpty())
                    <div class="mt-8 px-5 py-4 border rounded-md shadow-xl border-gray-200">
                        <h2 class="text-3xl sm:text-5xl text-center font-semibold text-gray-800 mb-4 px-2 brand-font">
                            You may also like
                        </h2>
                        <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 mt-5">
                            @foreach ($relatedProducts as $related)
                                <a href="{{ route('product.customer', $related->id) }}">
                                    <div
                                        class="dark:bg-gray-800 border border-gray-200 rounded-md overflow-hidden shadow hover:shadow-lg transition">
                                        @if ($product->images->first())
                                            <img src="{{ asset('storage/' . $related->images->first()->image_path) }}"
                                                class="w-full h-48 object-contain rounded-md"
                                                alt="{{ $product->product_name }}">
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}"
                                                class="w-full h-48 object-cover" alt="No Image">
                                        @endif
                                        <div class="p-4">
                                            <h3 class="text-sm sm:text-base font-semibold text-gray-800 truncate">
                                                {{ $related->product_name }}
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1 truncate">
                                                Category:
                                                {{ \Illuminate\Support\Str::title($related->category->category_name) }}
                                            </p>
                                            <div class="flex justify-between items-center mt-3">
                                                <span class="text-sm sm:text-sm text-green-700 font-bold">
                                                    ₱{{ number_format($related->price) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-80 z-50 hidden items-center justify-center p-4">
        <div class="relative max-w-4xl w-full">
            <button onclick="closeImageModal()"
                class="absolute top-2 right-2 text-white text-3xl font-bold">&times;</button>
            <img id="modalImage" src=""
                class="max-h-screen px-4 py-4 w-full object-contain rounded-md shadow-lg" alt="Preview">
        </div>
    </div>
    <footer class="bg-[#CDEBCB] text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center mb-6">
                <div class="mb-4 md:mb-0 text-center md:text-left">
                    <h2 class="text-2xl font-semibold brand-font text-green-800">Yalong's Gown Creation</h2>
                    <p class="text-sm text-green-800">Elegance worn with pride</p>
                </div>
                <div class="flex space-x-3">
                    <a href="https://web.facebook.com/yalongbridal" target="_blank" aria-label="Facebook"
                        class="hover:text-white text-green-800 transition">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M22 12a10 10 0 10-11.5 9.9v-7H8v-3h2.5v-2.3c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4H15c-1.2 0-1.6.8-1.6 1.6V12H17l-.5 3h-2v7A10 10 0 0022 12z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com/yourpage" target="_blank" aria-label="Instagram"
                        class="hover:text-white text-green-800 transition">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .3 2.5.5a5 5 0 011.8 1.2c.5.5.9 1.1 1.2 1.8.2.5.4 1.3.5 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 2-.5 2.5a5 5 0 01-1.2 1.8c-.5.5-1.1.9-1.8 1.2-.5.2-1.3.4-2.5.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.3-2.5-.5a5 5 0 01-1.8-1.2 5 5 0 01-1.2-1.8c-.2-.5-.4-1.3-.5-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-2 .5-2.5a5 5 0 011.2-1.8 5 5 0 011.8-1.2c.5-.2 1.3-.4 2.5-.5C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.2 0 6.9.1 5.6.2 4.4.5 3.5.9A7.2 7.2 0 00.9 3.5c-.4.9-.7 2.1-.8 3.4C0 8.2 0 8.7 0 12s0 3.8.1 5.1c.1 1.3.4 2.5.8 3.4.4.9 1 1.7 1.7 2.4.7.7 1.5 1.3 2.4 1.7.9.4 2.1.7 3.4.8 1.3.1 1.8.1 5.1.1s3.8 0 5.1-.1c1.3-.1 2.5-.4 3.4-.8a7.2 7.2 0 002.4-1.7c.7-.7 1.3-1.5 1.7-2.4.4-.9.7-2.1.8-3.4.1-1.3.1-1.8.1-5.1s0-3.8-.1-5.1c-.1-1.3-.4-2.5-.8-3.4a7.2 7.2 0 00-1.7-2.4c-.7-.7-1.5-1.3-2.4-1.7-.9-.4-2.1-.7-3.4-.8C15.8 0 15.3 0 12 0zM12 5.8a6.2 6.2 0 016.2 6.2A6.2 6.2 0 0112 18.2 6.2 6.2 0 015.8 12 6.2 6.2 0 0112 5.8m0-2.1a8.3 8.3 0 100 16.6 8.3 8.3 0 000-16.6zM18.4 4.6a1.4 1.4 0 110 2.8 1.4 1.4 0 010-2.8z" />
                        </svg>
                    </a>
                    <a href="https://tiktok.com/@yourpage" target="_blank" aria-label="TikTok"
                        class="hover:text-white text-green-800 transition">
                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                            <path
                                d="M12.5 2a1 1 0 011-1h3.75a.75.75 0 01.75.75v2.16a4.68 4.68 0 003.5 1.57.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 7.47 7.47 0 01-3.5-.88V17a5.5 5.5 0 11-5.5-5.5.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 2 2 0 102-2V2z" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="text-center text-sm text-green-800 mt-4 border-t border-green-600 pt-4">
                © 2025 Yalong’s Gown Creation. All rights reserved.
            </div>
        </div>
    </footer>
    <div id="fittingModal" class="hidden fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg w-full max-w-md relative">
            <button onclick="closeAppointmentModal()"
                class="absolute top-2 right-2 text-gray-400 hover:text-gray-700 dark:hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4 text-center">Fitting Appointment</h3>
                <form id="appointmentForm" action="{{ route('appointments.store') }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="product_id" id="appointmentProductId">
                    <input type="hidden" name="customer_id" value="{{ auth()->id() }}">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Branch</label>
                        <select name="branch" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <option value="" disabled selected>Select a branch</option>
                            <option value="Stall LGC 03 168 Shopping Mall Soler">Stall LGC 03 168 Shopping Mall Soler
                            </option>
                            <option value="Stall C9 Disensyo Pandi Wedding Depot">Stall C9 Disensyo Pandi Wedding Depot
                            </option>
                            <option value="Grace Park St Bagong Barrio Pandi Bulacan">Grace Park St Bagong Barrio Pandi
                                Bulacan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Types of Service</label>
                        <select name="types_of_service" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                            <option value="Custom Suit Creation">Custom Suit Creation
                            </option>
                            <option value="Custom Gown Creation">Custom Gown Creation</option>
                            <option value="Design Consultation">Design Consultation
                            </option>
                            <option value="Fitting Appointment" selected>Fitting Appointment</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date &
                            Time</label>
                        <input type="datetime-local" name="datetime" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Notes</label>
                        <textarea name="notes" rows="3"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            placeholder="Optional notes..."></textarea>
                    </div>
                    {{-- <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reference Image
                            (optional)</label>
                        <input type="file" name="reference" accept="image/*"
                            class="w-full text-sm text-gray-700 dark:text-gray-300 file:rounded-lg file:border-none file:bg-gray-100 file:text-sm file:px-4 file:py-2 dark:file:bg-gray-800 dark:file:text-white" />
                    </div> --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg shadow">
                            Confirm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function openAppointmentModal(productId) {
            document.getElementById('appointmentProductId').value = productId;
            document.getElementById('fittingModal').classList.remove('hidden');
        }

        function closeAppointmentModal() {
            document.getElementById('fittingModal').classList.add('hidden');
        }
    </script>
    {{-- <script>
        function selectSize(productId, size, stock) {
            const allLabels = document.querySelectorAll(`.size-option-${productId}`);
            allLabels.forEach(label => label.classList.remove('ring-2', 'ring-green-400'));

            const clickedLabel = document.querySelector(`.size-option-${productId}[data-size="${size}"]`);
            clickedLabel.classList.add('ring-2', 'ring-green-400');

            const hiddenInput = document.getElementById(`selectedSizeInput-${productId}`);
            if (hiddenInput) hiddenInput.value = size;

            const qtyWrapper = document.getElementById(`quantityWrapper-${productId}`);
            const qtyInput = document.getElementById(`quantityInput-${productId}`);
            qtyWrapper.classList.remove('hidden');
            qtyInput.max = stock;
            qtyInput.value = 1;
        }
    </script> --}}
    <script>
        function validateAndSubmit(productId) {
            const sizeInput = document.getElementById(`selectedSizeInput-${productId}`);
            if (!sizeInput || !sizeInput.value) {
                alert("Please select a size before ordering.");
                return;
            }
            const form = sizeInput.closest('form');
            if (form) form.submit();
        }
    </script>
    <script>
        function showImageModal(imageUrl) {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImageModal() {
            const modal = document.getElementById('imageModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        window.addEventListener('click', function(e) {
            const modal = document.getElementById('imageModal');
            const image = document.getElementById('modalImage');
            if (e.target === modal && !image.contains(e.target)) {
                closeImageModal();
            }
        });
    </script>
</x-app-layout>
