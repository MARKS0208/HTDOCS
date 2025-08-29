<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 pt-16 border-gray-200">
            <div class="relative p-6 border-2 border-gray-300 rounded-md shadow-md ">
                <a href="{{ route('materials.transaction') }}"
                    class="absolute text-gray-400 transition top-4 right-4 hover:text-green-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </a>

                <h2 class="mb-1 text-xl font-extrabold tracking-tight text-green-800 sm:text-3xl">
                    🧵 Material Inventory
                </h2>
                <p class="mb-4 text-sm text-gray-600">
                    A centralized system to monitor, control, and analyze fabric and material stock for operational
                    efficiency.
                </p>
                <div class="flex flex-wrap gap-3">
                    <div
                        class="flex items-center gap-2 px-5 py-3 text-blue-900 shadow-inner hover:shadow-2xl bg-gradient-to-br from-blue-100 to-blue-50 rounded-xl">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4 4h16v2H4zm0 6h16v2H4zm0 6h16v2H4z" />
                        </svg>
                        <span class="text-sm font-medium">Material Types: <span
                                class="font-bold">{{ $countMaterials }}</span>
                    </div>
                </div>
            </div>
            <div class="p-6 mt-6 border-2 border-gray-300 rounded-md shadow-md">
                <div class="flex flex-col gap-6 mb-8 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-green-800 sm:text-3xl">List of Materials</h1>
                        <p class="text-sm text-gray-500">Manage and track all raw materials such as fabrics, buttons,
                            zippers, and other supplies used in production.</p>
                    </div>
                    <div class="flex justify-end">
                        <button onclick="NewMaterial()"
                            class="w-full px-4 py-2 text-white transition bg-green-600 rounded-lg shadow hover:bg-green-800">
                            ➕ New Material
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto rounded-md">
                    <table id="example" class="min-w-full text-sm divide-y divide-gray-200">
                        <thead
                            class="hidden text-xs text-center text-white uppercase bg-green-600 md:table-header-group">
                            <tr>
                                <th class="px-6 py-4 text-left">#</th>
                                <th class="px-6 py-4 text-left">Material Image</th>
                                <th class="px-6 py-4 text-left">Material Name</th>
                                <th class="px-6 py-4 text-left">Description</th>
                                <th class="px-6 py-4 text-left">QTY</th>
                                <th class="px-6 py-4 text-left">Units</th>
                                <th class="px-6 py-4 text-left">Color</th>
                                <th class="px-6 py-4">
                                    <center>Storage Room</center>
                                </th>
                                <th class="px-6 py-4 text-center">Price</th>
                                <th class="px-6 py-4 text-center">
                                    <center>Action</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white border divide-y divide-gray-200">
                            @foreach ($materials as $material)
                                <tr>
                                    <td class="px-6 py-4 font-medium">{{ $loop->iteration }}.</td>
                                    <td class="px-6 py-4 font-medium">
                                        <img src="{{ asset('storage/' . $material->image_path) }}"
                                            class="object-cover w-16 h-16" alt="Product Image">
                                    </td>
                                    <td class="px-6 py-4">{{ ucwords($material->material_name) }}</td>
                                    <td class="px-6 py-4">{{ ucfirst($material->description) }}</td>
                                    <td class="px-6 py-4">{{ $material->quantity }}</td>
                                    <td class="px-6 py-4">{{ ucfirst($material->units) }}</td>
                                    <td class="px-6 py-4">{{ ucwords($material->color) }}</td>
                                    <td class="px-6 py-4 text-center">{{ $material->storage_room }}</td>
                                    <td class="px-6 py-4">₱ {{ $material->price }}</td>
                                    <td class="px-6 py-4 space-x-2 text-center">
                                        <button
                                            onclick="openEditMaterial({{ $material->id }}, '{{ $material->material_name }}', '{{ $material->description }}', '{{ $material->units }}', '{{ $material->color }}', {{ $material->quantity }}, '{{ $material->storage_room }}', {{ $material->price }})"
                                            class="px-3 py-1 text-white bg-blue-600 rounded hover:bg-blue-700">
                                            Edit
                                        </button>
                                        <button onclick="openDeleteMaterial({{ $material->id }})"
                                            class="px-3 py-1 text-white bg-red-600 rounded hover:bg-red-700">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="editMaterialModal"
        class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 bg-black bg-opacity-50">
        <div
            class="relative w-full max-w-xl p-6 transition-all duration-300 transform scale-95 bg-white shadow-2xl rounded-2xl animate-fade-in">
            <button onclick="closeEditMaterial()"
                class="absolute text-2xl font-bold leading-none text-gray-500 transition top-3 right-4 hover:text-red-500">
                &times;
            </button>
            <h2 class="mb-6 text-2xl font-bold text-green-700">Edit Material</h2>

            <form id="editMaterialForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">

                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Material Name</label>
                    <input type="text" id="edit_name" name="material_name" required
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Description</label>
                    <textarea id="edit_description" name="description" rows="3"
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500"></textarea>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Units</label>
                    <select id="edit_units" name="units"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Select Unit</option>
                        <option value="pieces">Pieces</option>
                        <option value="yards">Yards</option>
                        <option value="meters">Meters</option>
                        <option value="rolls">Rolls</option>
                        <option value="packs">Packs</option>
                        <option value="sets">Sets</option>
                        <option value="boxes">Boxes</option>
                        <option value="dozens">Dozens</option>
                        <option value="cones">Cones</option>
                        <option value="sheets">Sheets</option>
                        <option value="bundles">Bundles</option>
                        <option value="feet">Feet</option>
                        <option value="inches">Inches</option>
                    </select>
                </div>

                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Color</label>
                    <input type="text" id="edit_color" name="color"
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Quantity</label>
                    <input type="number" id="edit_quantity" name="quantity" min="0"
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Storage Room</label>
                    <input type="text" id="edit_storage" name="storage_room"
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Price</label>
                    <input type="number" id="edit_price" name="price" step="0.01" min="0"
                        class="w-full px-4 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>

                <div class="flex justify-end gap-2 pt-3 mt-4">
                    <button type="button" onclick="closeEditMaterial()"
                        class="px-4 py-2 text-gray-800 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 font-semibold text-white bg-blue-600 rounded hover:bg-blue-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div id="deleteMaterialModal"
        class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 bg-black bg-opacity-50">
        <div
            class="relative w-full max-w-sm p-6 transition-all duration-300 transform scale-95 bg-white shadow-2xl rounded-2xl animate-fade-in">
            <h2 class="mb-4 text-lg font-bold text-red-600">Delete Material</h2>
            <p class="mb-4 text-sm text-gray-600">Are you sure you want to delete this material?</p>
            <form id="deleteMaterialForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeDeleteMaterial()"
                        class="px-4 py-2 text-gray-800 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 font-semibold text-white bg-red-600 rounded hover:bg-red-700">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>


    <div id="newMaterialModal"
        class="fixed inset-0 z-50 flex items-center justify-center hidden px-4 bg-black bg-opacity-50">
        <div
            class="relative w-full max-w-xl p-6 transition-all duration-300 transform scale-95 bg-white shadow-2xl rounded-2xl animate-fade-in">
            <button onclick="document.getElementById('newMaterialModal').classList.add('hidden')"
                class="absolute text-2xl font-bold leading-none text-gray-500 transition top-3 right-4 hover:text-red-500 focus:outline-none">
                &times;
            </button>
            <h2 class="mb-6 text-2xl font-bold text-left text-green-700">
                ➕ Add New Material
            </h2>
            <form enctype="multipart/form-data" method="POST" action="{{ route('materials.store') }}">
                @csrf
                <div>
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Material Name</label>
                    <input type="text" name="material_name" required
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Description</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500"></textarea>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Units</label>
                    <select name="units"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        <option value="">Select Unit</option>
                        <option value="pieces">Pieces</option>
                        <option value="yards">Yards</option>
                        <option value="meters">Meters</option>
                        <option value="rolls">Rolls</option>
                        <option value="packs">Packs</option>
                        <option value="sets">Sets</option>
                        <option value="boxes">Boxes</option>
                        <option value="dozens">Dozens</option>
                        <option value="cones">Cones</option>
                        <option value="sheets">Sheets</option>
                        <option value="bundles">Bundles</option>
                        <option value="feet">Feet</option>
                        <option value="inches">Inches</option>
                    </select>
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Color</label>
                    <input type="text" name="color"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Quantity</label>
                    <input type="number" name="quantity" min="0"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Storage Room</label>
                    <input type="text" name="storage_room"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Price</label>
                    <input type="number" name="price" step="0.01" min="0"
                        class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block mb-1 text-sm font-semibold text-gray-700">Image</label>
                    <input type="file" name="image_path" accept="image/*"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" />
                    <small class="text-gray-500">Upload an image for this material.</small>
                </div>
                <div class="flex justify-end gap-2 pt-3 mt-4">
                    <button type="button"
                        onclick="document.getElementById('newMaterialModal').classList.add('hidden')"
                        class="px-4 py-2 text-gray-800 transition bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 font-semibold text-white transition bg-green-600 rounded hover:bg-green-700">
                        ➕ Add Material
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function NewMaterial() {
            const modal = document.getElementById('newMaterialModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeNewMaterial() {
            const modal = document.getElementById('newMaterialModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
    <script>
        function openEditMaterial(id, name, description, units, color, quantity, storage, price) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_units').value = units;
            document.getElementById('edit_color').value = color;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_storage').value = storage;
            document.getElementById('edit_price').value = price;

            // must match your Laravel route
            document.getElementById('editMaterialForm').action = `/materials/${id}/update`;

            document.getElementById('editMaterialModal').classList.remove('hidden');
            document.getElementById('editMaterialModal').classList.add('flex');
        }

        function closeEditMaterial() {
            document.getElementById('editMaterialModal').classList.add('hidden');
        }

        function openDeleteMaterial(id) {
            // must match your Laravel route
            document.getElementById('deleteMaterialForm').action = `/materials/${id}/delete`;

            document.getElementById('deleteMaterialModal').classList.remove('hidden');
            document.getElementById('deleteMaterialModal').classList.add('flex');
        }

        function closeDeleteMaterial() {
            document.getElementById('deleteMaterialModal').classList.add('hidden');
        }
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new DataTable('#example');
        });
    </script>
</x-app-layout>
