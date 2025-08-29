<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-300 mt-14">
            <div
                class="dark:bg-gray-800/90 backdrop-blur-md rounded-md shadow-md border-2 border-gray-300 p-8 relative duration-300">
                <button class="absolute top-5 right-5 text-gray-400 hover:text-green-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <div class="mb-6">
                    <h2
                        class="text-xl sm:text-3xl font-extrabold text-green-800 tracking-tight flex items-center gap-2">
                        🧑‍💼 User's Management
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500">
                        Track, filter, and manage all user roles in one place.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <div
                        class=" hover:shadow-2xl flex items-center gap-2 bg-gradient-to-br from-green-100 to-green-50 text-green-900 px-5 py-3 rounded-xl shadow-inner">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm7 2h-1.26A7 7 0 0 1 4.26 14H3a2 2 0 0 0-2 2v2h22v-2a2 2 0 0 0-2-2Z" />
                        </svg>
                        <span class="text-sm font-medium transition-transform hover:scale-[1.01] ">Administrator: <span
                                class="font-bold">{{ $countAdministrator }}</span></span>
                    </div>
                    <div
                        class=" hover:shadow-2xl flex items-center gap-2 bg-gradient-to-br from-yellow-100 to-yellow-50 text-yellow-900 px-5 py-3 rounded-xl shadow-inner">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm6 1h-1a5 5 0 0 0-10 0H6a3 3 0 0 0-3 3v1h18v-1a3 3 0 0 0-3-3Z" />
                        </svg>
                        <span class="text-sm font-medium transition-transform hover:scale-[1.01]">Designer: <span
                                class="font-bold bg-red border-gray-700">{{ $countDesigner }}</span></span>
                    </div>
                </div>
            </div>
            <div class="border-2 border-gray-300 rounded-md shadow-md p-6 mt-6">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-green-800">🧑‍💼 List of Users</h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Easily view, filter, and manage all registered users including administrators, designers,
                            and clients.
                        </p>
                    </div>
                    <div class="flex justify-end mb-4">
                        <button onclick="document.getElementById('addUserModal').classList.remove('hidden')"
                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded shadow transition inline-block">
                            ➕ New User
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table id="example" class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-green-600 text-white uppercase text-xs hidden md:table-header-group">
                            <tr>
                                <th class="px-6 py-4 text-left">#</th>
                                <th class="px-6 py-4 text-left">Full Name</th>
                                <th class="px-6 py-4 text-left">Email Address</th>
                                <th class="px-6 py-4 text-left">User Level</th>
                                <th class="px-6 py-4 text-left">Phone Number</th>
                                <th class="px-6 py-4 text-left">Date</th>
                                <th class="px-6 py-4">
                                    <center>Action</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($users as $user)
                                <tr
                                    class="hover:bg-green-50 block md:table-row mb-4 md:mb-0 border-b border-gray-200 md:border-0">
                                    <td class="px-6 py-4 font-medium md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">#</span>
                                        {{ $loop->iteration }}.
                                    </td>

                                    <td class="px-6 py-4 md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">Full
                                            Name</span>
                                        {{ $user->name }}
                                    </td>

                                    <td class="px-6 py-4 md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">Email</span>
                                        {{ $user->email }}
                                    </td>

                                    <td class="px-6 py-4 md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">User
                                            Role</span>
                                        {{ $user->user_level }}
                                    </td>

                                    <td class="px-6 py-4 md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">Phone</span>
                                        {{ $user->phone_number }}
                                    </td>

                                    <td class="px-6 py-4 md:table-cell block">
                                        <span class="block md:hidden text-gray-500 font-semibold">Date</span>
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>

                                    <td class="px-6 py-4 space-x-2 md:table-cell block mt-3 md:mt-0 text-center">
                                        <button
                                            onclick="openEditUserModal({
                                                id: {{ $user->id }},
                                                name: '{{ $user->name }}',
                                                email: '{{ $user->email }}',
                                                phone_number: '{{ $user->phone_number }}',
                                                 branch: '{{ $user->branch }}',
                                                user_level: '{{ $user->user_level }}'
                                            })"
                                            class="px-3 py-1 text-white bg-blue-600 rounded hover:bg-blue-700">
                                            View
                                        </button>

                                        <button onclick="confirmDelete({{ $user->id }})"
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
    <div id="editUserModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
        <div
            class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl relative animate-fade-in duration-300 transform transition-all scale-95">
            <button onclick="closeEditUserModal()"
                class="absolute top-3 right-4 text-gray-500 hover:text-red-500 text-2xl font-bold leading-none">&times;</button>
            <h3 id="editModalTitle" class="text-lg font-semibold mb-4 text-blue-600">Account Information
            </h3>
            <form method="POST" id="editUserForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="user_id" id="edit_user_id">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="edit_name" name="name" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email
                        Address</label>
                    <input type="email" id="edit_email" name="email" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone
                        Number</label>
                    <input type="text" id="edit_phone_number" name="phone_number" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">User Role</label>
                    <select name="branch" id="edit_branch" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="" disabled>Select a role</option>
                        <option value="Stall LGC 03 168 Shopping Mall Soler">Stall LGC 03 168 Shopping Mall Soler
                        </option>
                        <option value="St Binondo Manila">St Binondo Manila</option>
                        <option value="Stall C9 Disensyo Pandi Wedding Depot">Stall C9 Disensyo Pandi Wedding Depot
                        </option>
                        <option value="Grace Park St Bagong Barrio Pandi Bulacan">Grace Park St Bagong Barrio Pandi
                            Bulacan</option>
                    </select>
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">User Role</label>
                    <select name="user_level" id="edit_user_level" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="" disabled>Select a role</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Designer">Designer</option>
                        <option value="Client">Client</option>
                    </select>
                </div>
                <div class="relative mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" id="edit_password" name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm pr-10 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="relative mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm
                        Password</label>
                    <input type="password" id="edit_password_confirmation" name="password_confirmation"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm pr-10 focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeEditUserModal()"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded text-gray-800">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>
    <div id="deleteModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 backdrop-blur-sm px-4">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl relative animate-fade-in">
            <h3 class="text-xl font-bold text-red-600 mb-2">
                ⚠️ Confirm Permanent Deletion
            </h3>
            <p class="text-sm text-gray-700 mb-4">
                You are about to delete this user account. <span class="font-semibold text-red-500">This action cannot
                    be undone.</span>
                Once deleted, <span class="italic">you will no longer be able to recover any of their data or activity
                    history</span>.
            </p>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-2 text-sm rounded mb-4">
                Deleting this user will remove all associated data including login credentials and personal information.
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeDeleteModal()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md text-sm font-medium transition">
                        ❌ Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md text-sm font-semibold shadow-sm transition">
                        🗑️ Yes, Delete Permanently
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div id="addUserModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
        <div
            class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl relative animate-fade-in duration-300 transform transition-all scale-95">
            <button onclick="document.getElementById('addUserModal').classList.add('hidden')"
                class="absolute top-3 right-4 text-gray-500 hover:text-red-500 transition text-2xl font-bold leading-none focus:outline-none">
                &times;
            </button>
            <h3 class="text-lg font-semibold mb-4 text-green-700">➕ Add New User
            </h3>
            <form action="{{ route('new-user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email
                        Address</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone
                        Number</label>
                    <input type="text" name="phone_number" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500" />
                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Branch</label>
                    @php
                        $userBranch = Auth::user()->branch;
                    @endphp

                    <select name="branch" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500">
                        <option value="" disabled {{ !$userBranch ? 'selected' : '' }}>Select Branch</option>

                        <option value="Stall LGC 03 168 Shopping Mall Soler"
                            {{ $userBranch == 'Stall LGC 03 168 Shopping Mall Soler' ? 'selected' : '' }}>
                            Stall LGC 03 168 Shopping Mall Soler
                        </option>

                        <option value="St Binondo Manila" {{ $userBranch == 'St Binondo Manila' ? 'selected' : '' }}>
                            St Binondo Manila
                        </option>

                        <option value="Stall C9 Disensyo Pandi Wedding Depot"
                            {{ $userBranch == 'Stall C9 Disensyo Pandi Wedding Depot' ? 'selected' : '' }}>
                            Stall C9 Disensyo Pandi Wedding Depot
                        </option>

                        <option value="Grace Park St Bagong Barrio Pandi Bulacan"
                            {{ $userBranch == 'Grace Park St Bagong Barrio Pandi Bulacan' ? 'selected' : '' }}>
                            Grace Park St Bagong Barrio Pandi Bulacan
                        </option>
                    </select>

                </div>
                <div class="mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">User Role</label>
                    <select name="user_level" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500">
                        <option value="" disabled selected>Select a role</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Designer">Designer</option>
                        <option value="Client">Client</option>
                    </select>
                </div>
                <div class="relative mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm pr-10 focus:ring-2 focus:ring-green-500" />
                    <button type="button" onclick="togglePassword('password', this)"
                        class="absolute right-3 top-9 text-gray-400 hover:text-green-600 text-lg focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 eye-icon" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <div class="relative mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm
                        Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm pr-10 focus:ring-2 focus:ring-green-500" />
                    <button type="button" onclick="togglePassword('password_confirmation', this)"
                        class="absolute right-3 top-9 text-gray-400 hover:text-green-600 text-lg focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 eye-icon" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="document.getElementById('addUserModal').classList.add('hidden')"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Save
                    </button>
                </div>

            </form>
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
        function openEditUserModal(user) {
            const form = document.getElementById('editUserForm');
            form.action = `/users/${user.id}`;
            document.getElementById('edit_user_id').value = user.id;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_phone_number').value = user.phone_number;
            document.getElementById('edit_user_level').value = user.user_level;
            document.getElementById('edit_branch').value = user.branch;

            document.getElementById('edit_password').value = '';
            document.getElementById('edit_password_confirmation').value = '';

            document.getElementById('editUserModal').classList.remove('hidden');
        }

        function closeEditUserModal() {
            document.getElementById('editUserModal').classList.add('hidden');
        }

        function openAddUserModal() {
            document.getElementById('addUserModal').classList.remove('hidden');
        }

        function closeAddUserModal() {
            document.getElementById('addUserModal').classList.add('hidden');
        }
    </script>

    <script>
        function confirmDelete(userId) {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            form.action = `/users/${userId}`;
            modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const svg = button.querySelector('svg');

            if (input.type === 'password') {
                input.type = 'text';
                svg.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.974 9.974 0 012.223-3.592m1.34-1.34A9.976 9.976 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.965 9.965 0 01-4.425 5.162M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18" />
        `;
            } else {
                input.type = 'password';
                svg.innerHTML = `
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        `;
            }
        }
    </script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-app-layout>
