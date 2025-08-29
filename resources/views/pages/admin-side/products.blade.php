<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 pt-16 border-gray-300">
            <div class="relative p-8 duration-300 border-2 border-gray-300 rounded-md shadow-sm backdrop-blur-md">
                <button class="absolute text-gray-400 transition top-5 right-5 hover:text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <div class="mb-4">
                    <h2
                        class="flex items-center gap-2 text-xl font-extrabold tracking-tight text-green-800 sm:text-3xl">
                        🧵 Products Management
                    </h2>
                    <p class="text-xs text-gray-500 sm:text-sm">
                        Manage gown and suit categories, add fabrics, and organize styles all in one place.
                    </p>
                </div>
                <div class="flex flex-wrap">
                    <div
                        class="flex items-center gap-2 px-5 py-3 text-purple-900 shadow-inner hover:shadow-2xl bg-gradient-to-br from-purple-100 to-purple-50 rounded-xl">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2a10 10 0 0 0-6.93 17.07l-.77 2.12a1 1 0 0 0 1.27 1.27l2.12-.77A10 10 0 1 0 12 2Zm0 18a8 8 0 1 1 8-8 8 8 0 0 1-8 8Z" />
                        </svg>
                        <span class="text-sm font-medium">Garment Categories: <span
                                class="font-bold">{{ $countCategories }}</span></span>
                    </div>
                </div>
            </div>
            <div class="p-6 mt-4 border-2 border-gray-300 rounded-md shadow-md">
                <div class="flex flex-col gap-2 mb-6 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-xl font-bold text-green-800 sm:text-2xl">🧵 List of Garments
                    </h2>
                    <div class="flex justify-end mb-4">
                        <button onclick="document.getElementById('addProductModal').classList.remove('hidden')"
                            class="inline-block px-4 py-2 text-sm font-medium text-white transition bg-green-600 rounded shadow hover:bg-green-700">
                            ➕ New Product
                        </button>
                    </div>
                </div>
                <div id="filterButtons"
                    class="relative z-10 flex hidden gap-3 px-2 overflow-x-auto sm:px-4 flex-nowrap sm:justify-center sm:flex no-scrollbar scroll-smooth">
                    <a href="{{ route('product.management', ['category' => 'All']) }}"
                        class="px-4 py-2 text-xs sm:text-sm rounded-full transition
    {{ request('category') === 'All' && !request('gender')
        ? 'bg-green-600 text-white shadow-md'
        : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                        All
                    </a>
                    @foreach (['Unisex', 'Men', 'Women', 'Kids'] as $gender)
                        <a href="{{ route('product.management', ['gender' => $gender]) }}"
                            class="px-4 py-2 text-xs sm:text-sm rounded-full transition
            {{ request('gender') === $gender
                ? 'bg-green-600 text-white shadow-md'
                : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                            {{ $gender }}
                        </a>
                    @endforeach
                </div>
                @if ($products->isEmpty())
                    <div class="flex flex-col items-center justify-center pt-16 text-center">
                        <div class="p-4 bg-gray-100 rounded-full shadow-md">
                            <svg class="w-8 h-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-gray-700">No products found</h3>
                        <p class="mt-2 text-sm text-gray-500 max-w-md">
                            We couldn’t find any products that match your search or filters.
                            Try adjusting your filters or browse other categories.
                        </p>
                        <a href="{{ route('product.management', ['category' => 'All']) }}"
                            class="mt-6 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg shadow hover:bg-green-700 transition">
                            Reset Filters
                        </a>
                    </div>
                @endif
                <div
                    class="grid grid-cols-2 sm:grid-cols-2 sm:px-4 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6 mt-8 justify-center">
                    @foreach ($products as $product)
                        <div
                            class="relative overflow-hidden transition-transform border border-gray-300 rounded-xl shadow-md hover:scale-105 hover:shadow-lg group">
                            <div class="absolute top-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition">
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 rounded-full bg-red-600 text-white text-xs hover:bg-red-700 shadow">
                                        🗑
                                    </button>
                                </form>
                            </div>
                            <a href="{{ route('product.administrator', $product->id) }}">
                                @if ($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                        class="object-contain w-full h-32 sm:h-48 p-4" alt="Product Image">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}"
                                        class="object-cover w-full h-48 bg-gray-100" alt="No Image">
                                @endif
                            </a>
                            <div class="p-4 text-center">
                                <h3 class="text-sm font-bold text-gray-800 truncate">{{ $product->product_name }}</h3>
                                <p class="text-xs text-gray-500">Category: {{ $product->category->category_name }}</p>
                                <p class="text-xs text-gray-600">Fabric: {{ $product->fabric->fabric_name }}</p>
                                <div class="flex flex-wrap justify-center gap-1 mt-2">
                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">S:
                                        {{ $product->size_small }}</span>
                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">M:
                                        {{ $product->size_medium }}</span>
                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">L:
                                        {{ $product->size_large }}</span>
                                    <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded-full">XL:
                                        {{ $product->size_extra_large }}</span>
                                </div>

                                {{-- Price --}}
                                <div class="mt-3">
                                    <span class="text-lg font-bold text-green-700">₱ {{ $product->price }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
    <div id="addProductModal"
        class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 bg-black bg-opacity-50">
        <div
            class="relative w-full max-w-xl p-6 transition-all duration-300 transform scale-95 bg-white shadow-2xl rounded-2xl animate-fade-in">
            <button onclick="document.getElementById('addProductModal').classList.add('hidden')"
                class="absolute text-2xl font-bold leading-none text-gray-500 transition top-3 right-4 hover:text-red-500 focus:outline-none">
                &times;
            </button>
            <h2 class="mb-6 text-2xl font-bold text-left text-green-700">
                ➕ Add New Product
            </h2>
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Product
                        Name</label>
                    <input type="text" name="product_name" required
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Garment
                        Category</label>
                    <select name="garment_category_id" required
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Fabric Type</label>
                    <select name="type_of_fabric_id" required
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        @foreach ($fabrics as $fabric)
                            <option value="{{ $fabric->id }}">{{ $fabric->fabric_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Clothing Part</label>
                    <select name="clothing_part" required
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option selected>-- Select --</option>
                        <option value="Top">Top</option>
                        <option value="Bottom">Bottom</option>
                    </select>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"></textarea>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Product
                        Images</label>
                    <input type="file" name="images[]" multiple
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" />
                    <small class="text-gray-500">You can upload multiple images.</small>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Product
                        Price</label>
                    <input type="text" name="price"
                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" />
                </div>
                <div class="grid grid-cols-2 gap-4 mt-2 mb-1">
                    <div>
                        <label class="block mb-1 text-sm font-semibold text-gray-700">Size
                            Small</label>
                        <input type="text" name="size_small"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" />
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-semibold text-gray-700">Size
                            Medium</label>
                        <input type="text" name="size_medium"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" />
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-semibold text-gray-700">Size
                            Large</label>
                        <input type="text" name="size_large"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" />
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-semibold text-gray-700">Size
                            XL</label>
                        <input type="text" name="size_extra_large"
                            class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg" />
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-3 mt-4">
                    <button type="button"
                        onclick="document.getElementById('addProductModal').classList.add('hidden')"
                        class="px-4 py-2 text-gray-800 transition bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 font-semibold text-white transition bg-green-600 rounded hover:bg-green-700">
                        ➕ Save Product
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-app-layout>
