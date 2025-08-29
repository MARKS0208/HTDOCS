<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-200 mt-14">
            <div class=" rounded-md shadow-md border-2 border-gray-300 p-6 relative">
                <button class="absolute text-gray-400 transition top-4 right-4 hover:text-green-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <h2 class="mb-1 text-xl font-extrabold tracking-tight text-green-800 sm:text-3xl">
                    🧵 Fabric Categories
                </h2>
                <p class="mb-4 text-sm text-gray-600">
                    Manage and explore different types of fabrics available in the system.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div
                        class="flex items-center gap-2 px-5 py-3 text-blue-900 shadow-inner hover:shadow-2xl bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4h16v2H4zm0 6h16v2H4zm0 6h16v2H4z" />
                        </svg>
                        <span class="text-sm font-medium">Fabric Types: <span
                                class="font-bold">{{ $countFabrics }}</span></span>
                    </div>
                </div>
            </div>
            <div class="p-6 mt-6 border-2 border-gray-300 rounded-md shadow-lg">
                <div class="flex flex-col gap-2 mb-6 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-2xl font-bold text-green-800">🧵 List of Fabrics</h2>
                    <div class="flex justify-end mb-4">
                        <button onclick="document.getElementById('addFabricModal').classList.remove('hidden')"
                            class="inline-block px-4 py-2 text-sm font-medium text-white transition bg-green-600 rounded shadow hover:bg-green-700">
                            🧶 New Fabric
                        </button>
                    </div>
                </div>
                @if ($fabrics->count())
                    <div class="grid grid-cols-1 gap-6 mt-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($fabrics as $fabric)
                            <div
                                class="overflow-hidden transition border-2 border-gray-300 rounded-lg shadow-md hover:shadow-xl">
                                <img src="{{ asset('storage/' . $fabric->image_path) }}" alt="Fabric Image"
                                    class="object-cover w-full h-48">
                                <div class="p-4">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $fabric->fabric_name }}</h3>
                                    <p class="text-sm text-gray-700">Texture: {{ $fabric->texture }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div
                        class="flex flex-col items-center justify-center py-20 text-center text-gray-500 animate-fade-in">
                        <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c.667-1 2.667-1 3.333 0m-6.666 0C9.333 7 11.333 7 12 8m0 4v.01M4.929 4.929a10 10 0 1 1 14.142 14.142A10 10 0 0 1 4.93 4.93z" />
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-600">No fabrics found</h3>
                        <p class="mt-2 text-sm text-gray-500">Start by adding a new fabric to populate this list.</p>
                    </div>
                @endif

            </div>
        </div>
    </div>
    </div>
    <div id="addFabricModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50">
        <div
            class="relative w-full max-w-xl p-6 transition-all duration-300 transform scale-95 bg-white shadow-2xl rounded-2xl animate-fade-in">
            <h3 class="mb-4 text-lg font-semibold text-green-700">🧶 Add New Fabric</h3>
            <form action="{{ route('fabrics.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Fabric Name</label>
                    <input type="text" name="fabric_name" placeholder="e.g. Satin, Chiffon"
                        class="w-full px-3 py-2 border-gray-300 rounded focus:ring-2 focus:ring-green-400">
                </div>
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Texture</label>
                    <input type="text" name="texture" placeholder="e.g. Smooth, Rough, Silky"
                        class="w-full px-3 py-2 border-gray-300 rounded focus:ring-2 focus:ring-green-400">
                </div>
                <div class="mb-4">
                    <label class="block mb-1 text-sm font-medium text-gray-700">Fabric Image</label>
                    <input type="file" name="image_path" accept="image/*"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-green-400 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('addFabricModal').classList.add('hidden')"
                        class="px-4 py-2 text-gray-800 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 text-white bg-green-600 rounded hover:bg-green-700">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
