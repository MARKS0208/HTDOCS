<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-200 mt-14">
            <div class="border-2 rounded-md shadow-md border-gray-300 p-6 relative">
                <button class="absolute top-4 right-4 text-gray-400 hover:text-green-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <h2 class="text-xl sm:text-3xl font-extrabold text-green-800 mb-1 tracking-tight">
                    🧵 Garment Categories
                </h2>
                <p class="text-sm text-gray-600 mb-4">
                    Manage and explore different types of fabrics available in the system.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div
                        class="hover:shadow-2xl flex items-center gap-2 bg-gradient-to-br from-blue-100 to-blue-50 text-blue-900 px-5 py-3 rounded-xl shadow-inner">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4h16v2H4zm0 6h16v2H4zm0 6h16v2H4z" />
                        </svg>
                        <span class="text-sm font-medium">Garment Types: <span
                                class="font-bold">{{ $countCategories }}</span></span>
                    </div>
                </div>
            </div>
            <div class="border-2 border-gray-300 rounded-md shadow-md p-6 mt-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                    <h2 class="text-xl sm:text-2xl font-bold text-green-800">🧵 List of Categories
                    </h2>
                    <div class="flex justify-end mb-4">
                        <button onclick="document.getElementById('addCategoryModal').classList.remove('hidden')"
                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded shadow transition inline-block">
                            ➕ New Category
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table id="example" class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-green-600 text-white uppercase text-xs hidden md:table-header-group">
                            <tr>
                                <th class="px-6 py-3">#</th>
                                <th class="px-6 py-3">Category Name</th>
                                <th class="px-6 py-3">Description</th>
                                <th class="px-6 py-3">Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="animate-fade-in transition-transform hover:scale-[1.005]">
                                    <td class="px-6 py-4 font-medium">{{ $loop->iteration }}.</td>
                                    <td class="px-6 py-4">{{ $category->category_name }}</td>
                                    <td class="px-6 py-4 display-nowrap">{{ $category->description }}</td>
                                    <td class="px-6 py-4">{{ $category->gender }}</td>
                                    {{-- <td class="px-6 py-4 flex gap-2">
                                        <button onclick="openEditModal({{ $category }})"
                                            class="text-blue-600 hover:underline">Edit</button>

                                        <button onclick="openDeleteModal({{ $category->id }})"
                                            class="text-red-600 hover:underline">Delete</button>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div id="addCategoryModal"
                class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                <div
                    class="bg-white rounded-2xl p-6 w-full max-w-xl shadow-2xl relative animate-fade-in duration-300 transform transition-all scale-95">
                    <h3 class="text-lg font-semibold mb-4 text-green-700">➕ Add Garment Category
                    </h3>
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Category Name</label>
                            <input type="text" name="category_name"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-400">
                        </div>
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Description</label>
                            <textarea rows="3" name="description"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-400"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Gender</label>
                            <select name="gender"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-green-400">
                                <option value="Unisex" selected>Unisex</option>
                                <option value="Men">Men</option>
                                <option value="Women">Women</option>
                                <option value="Kids">Kids</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button"
                                onclick="document.getElementById('addCategoryModal').classList.add('hidden')"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="editCategoryModal"
                class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                <div class="bg-white rounded-2xl p-6 w-full max-w-xl shadow-2xl relative">
                    <h3 class="text-lg font-semibold mb-4 text-blue-700">Edit Garment Category</h3>
                    <form id="editCategoryForm" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Category Name</label>
                            <input type="text" id="editCategoryName" name="category_name"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Description</label>
                            <textarea rows="3" id="editDescription" name="description"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block mb-1 text-sm font-medium">Gender</label>
                            <select id="editGender" name="gender"
                                class="w-full border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-blue-400">
                                <option value="Unisex">Unisex</option>
                                <option value="Men">Men</option>
                                <option value="Women">Women</option>
                                <option value="Kids">Kids</option>
                            </select>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button"
                                onclick="document.getElementById('editCategoryModal').classList.add('hidden')"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
            <div id="deleteCategoryModal"
                class="fixed top-0 left-0 w-full h-full bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl relative">
                    <h3 class="text-lg font-semibold mb-4 text-red-700">⚠️ Confirm Deletion</h3>
                    <p class="text-gray-700 mb-4">Are you sure you want to delete this category?</p>
                    <form id="deleteCategoryForm" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="flex justify-end gap-2">
                            <button type="button"
                                onclick="document.getElementById('deleteCategoryModal').classList.add('hidden')"
                                class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancel</button>
                            <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new DataTable('#example');
        });
    </script>
    <script>
        function openEditModal(category) {
            document.getElementById('editCategoryModal').classList.remove('hidden');
            document.getElementById('editCategoryForm').action = `/categories/${category.id}`;
            document.getElementById('editCategoryName').value = category.category_name;
            document.getElementById('editDescription').value = category.description;
            document.getElementById('editGender').value = category.gender;
        }

        function openDeleteModal(categoryId) {
            document.getElementById('deleteCategoryModal').classList.remove('hidden');

            document.getElementById('deleteCategoryForm').action = `/categories/${categoryId}`;
        }
    </script>

</x-app-layout>
