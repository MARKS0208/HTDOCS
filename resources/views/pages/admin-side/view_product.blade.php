<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-300 mt-14">
            <div
                class="dark:bg-gray-800/90 backdrop-blur-md rounded-md shadow-md border-2 border-gray-300 p-8 relative duration-300">
                <nav class="flex mb-4 text-sm px-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('product.management') }}"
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
                    class="dark:bg-gray-800 rounded-md shadow-md overflow-hidden border border-gray-300 transition-transform">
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
                            <h3 class="text-lg sm:text-2xl font-bold text-gray-800">
                                {{ $product->product_name }}
                            </h3>
                            <p class="text-sm sm:text-base text-gray-500 mb-2">
                                Category: {{ $product->category->category_name }}
                            </p>
                            <p class="text-sm sm:text-base text-gray-700 mb-2">
                                Fabric: {{ $product->fabric->fabric_name }}
                            </p>
                            <p class="text-sm sm:text-base text-gray-700 mb-4">
                                Texture: {{ $product->fabric->texture }}
                            </p>
                            <div class="mb-4">
                                <h4 class="text-sm sm:text-base font-semibold text-gray-800">Available
                                    Sizes:</h4>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 mt-2">
                                    <span
                                        class="px-2 py-1 text-center text-xs sm:text-sm bg-green-100 text-green-800 rounded-full">
                                        S: {{ $product->size_small }} in stock
                                    </span>
                                    <span
                                        class="px-2 py-1 text-center text-xs sm:text-sm bg-green-100 text-green-800 rounded-full">
                                        M: {{ $product->size_medium }} in stock
                                    </span>
                                    <span
                                        class="px-2 py-1 text-center text-xs sm:text-sm bg-green-100 text-green-800 rounded-full">
                                        L: {{ $product->size_large }} in stock
                                    </span>
                                    <span
                                        class="px-2 py-1 text-center text-xs sm:text-sm bg-green-100 text-green-800 rounded-full">
                                        XL: {{ $product->size_extra_large }} in stock
                                    </span>
                                </div>
                            </div>
                            <div class="mb-4">
                                <h4 class="text-sm sm:text-base font-semibold text-gray-800">
                                    Description:</h4>
                                <p class="text-sm sm:text-base text-gray-700 mt-2">
                                    {{ $product->description }}
                                </p>
                            </div>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-lg sm:text-xl text-green-700 font-bold">
                                    ₱ {{ $product->price }}
                                </span>
                                <a href="{{ route('virtual.product.administrator', $product->id) }}"
                                    class="inline-flex items-center gap-2 text-sm sm:text-base font-medium bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-full shadow transition duration-200">
                                    TRY ON
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M20 7.5L12 3 4 7.5M4 7.5v9l8 4.5 8-4.5v-9M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @if ($relatedProducts->isNotEmpty())
                    <div class="mt-8 px-5 py-4 border rounded-md shadow-xl border-gray-300">
                        <h2
                            class="text-xl sm:text-2xl text-center font-semibold text-gray-800 mb-4 px-2">
                            You may also like
                        </h2>
                        <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 mt-5">
                            @foreach ($relatedProducts as $related)
                                <a href="{{ route('product.administrator', $related->id) }}">
                                    <div
                                        class="dark:bg-gray-800 border border-gray-300 rounded-md overflow-hidden shadow-md hover:shadow-lg transition">
                                        @if ($product->images->first())
                                            <img src="{{ asset('storage/' . $related->images->first()->image_path) }}"
                                                class="w-full h-48 object-contain rounded-md"
                                                alt="{{ $product->product_name }}">
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}"
                                                class="w-full h-48 object-cover" alt="No Image">
                                        @endif
                                        <div class="p-4">
                                            <h3
                                                class="text-sm sm:text-base font-semibold text-gray-800 truncate">
                                                {{ $related->product_name }}
                                            </h3>
                                            <p class="text-sm text-gray-500 mt-1 truncate">
                                                Category:
                                                {{ \Illuminate\Support\Str::title($related->category->category_name) }}
                                            </p>
                                            <div class="flex justify-between items-center mt-3">
                                                <span
                                                    class="text-sm sm:text-sm text-green-700 font-bold">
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
