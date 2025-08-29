<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-300 mt-14">
            <div class="border-2 rounded-md shadow-md border-gray-300 p-6 relative animate-fade-in">
                <button class="absolute top-4 right-4 text-gray-400 hover:text-green-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>

                <h2 class="text-2xl font-bold text-green-800 mb-1 sm:text-3xl">📋 Order Management</h2>
                <p class="text-xs sm:text-sm text-gray-500 mb-5">
                    View, update, and organize all customer orders — including service types, status, and payment
                    details.
                </p>


                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                    <div
                        class="bg-blue-100 text-blue-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        READY TO PICK UP: <span class="font-bold">{{ $countReadyToPickUp }}</span>
                    </div>
                    {{-- <div
                        class="bg-pink-100 text-pink-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center">
                        CANCELLED: <span class="font-bold">5</span>
                    </div> --}}
                    <div
                        class="bg-yellow-100 text-yellow-900 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        IN PROGRESS: <span class="font-bold">{{ $countInProgress }}</span>
                    </div>
                    <div
                        class="bg-green-100 text-green-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        <span>COMPLETED:</span>
                        <span class="font-bold">{{ $countCompleted }}</span>
                    </div>
                    <div
                        class="bg-gray-100 text-gray-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        <span>REVENUES:</span>
                        <span class="font-bold text-green-600">₱{{ $totalRevenue }}</span>
                    </div>

                </div>
            </div>
            <div class="border-2 border-gray-300 rounded-md shadow-md p-6 mt-6">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-green-800">List of Orders
                        </h1>
                        <p class="text-sm text-gray-500">View, filter, and manage customer gown
                            orders efficiently.</p>
                    </div>
                    <div class="flex justify-end">
                        <button data-modal-target="newOrderModal" data-modal-toggle="newOrderModal"
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow transition">
                            ➕ New Order
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table id="example" class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-green-600 border-2 border-gray-300 text-white uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4 text-left">Order ID</th>
                                <th class="px-6 py-4 text-left">Customer Name</th>
                                <th class="px-6 py-4 text-left">Type of Service</th>
                                <th class="px-6 py-4 text-left">Phone Number</th>
                                <th class="px-6 py-4 text-left">Downpayment</th>
                                <th class="px-6 py-4 text-left">Total Amount</th>
                                <th class="px-6 py-4 text-left">Remaining Balance</th>
                                <th class="px-6 py-4 text-left">Updated At</th>
                                <th class="px-6 py-4 text-left">Status</th>
                                <th class="px-6 py-4 text-center">
                                    <center>Actions</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($orders as $order)
                                <tr class="animate-fade-in transition-transform hover:scale-[1.005]">
                                    <td>ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>

                                    <td class="px-6 py-4">
                                        {{ optional($order->appointment->customer)->name ?? 'No phone number available' }}
                                    </td>
                                    <td class="px-6 py-4">{{ $order->appointment->types_of_service }}</td>
                                    <td class="px-6 py-4">
                                        {{ optional($order->appointment->customer)->phone_number ?? 'No phone number available' }}
                                    </td>
                                    @php
                                        $downpayment = $order->appointment->measurement->downpayment;
                                        $total = $order->amount;
                                        $balance = $total - $downpayment;
                                    @endphp

                                    <td class="px-6 py-4">₱{{ number_format($downpayment) }}</td>
                                    <td class="px-6 py-4">₱{{ number_format($total) }}</td>
                                    <td class="px-6 py-4 text-red-600 font-semibold">₱{{ number_format($balance) }}
                                    </td>
                                    <td class="px-6 py-4">{{ $order->updated_at }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($order->status === 'in_progress')
                                            <span
                                                class="inline-flex items-center gap-1 bg-yellow-200 text-yellow-800 px-4 py-1 rounded-full text-xs font-semibold">
                                                IN PROGRESS
                                            </span>
                                        @elseif ($order->status === 'ready_to_pick_up')
                                            <span
                                                class="inline-flex items-center gap-1 bg-blue-200 text-blue-800 px-4 py-1 rounded-full text-xs font-semibold">
                                                READY TO PICK UP
                                            </span>
                                        @elseif ($order->status === 'completed')
                                            <span
                                                class="inline-flex items-center gap-1 bg-green-200 text-green-800 px-4 py-1 rounded-full text-xs font-semibold">
                                                COMPLETED
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center space-x-2">
                                        @php
                                            $formattedOrderId = 'ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);
                                            $customerName =
                                                optional($order->appointment->customer)->name ?? 'No Customer Name';
                                        @endphp
                                        <button
                                            onclick="openEditModal({{ $order->id }}, '{{ $order->amount }}', '{{ $order->status }}', '{{ addslashes($customerName) }}', '{{ $formattedOrderId }}', '{{ $order->appointment_id }}')"
                                            class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-700 bg-blue-100 rounded hover:bg-blue-200">
                                            View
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
    @php
        $appointmentData = $appointments->mapWithKeys(function ($a) {
            return [
                $a->id => [
                    'name' => $a->customer_name,
                    'service' => $a->types_of_service,
                    'phone_number' => $a->customer->phone_number,
                ],
            ];
        });
    @endphp
    <div id="editModal" class="fixed inset-0 z-50 hidden backdrop-blur-sm flex items-center justify-center">
        <div class="relative w-full max-w-md mx-auto">
            <div class="bg-white rounded-xl border border-gray-300 shadow-lg">
                <div class="flex items-center justify-between p-4 border-b rounded-t">
                    <h3 class="text-lg sm:text-xl font-semibold text-green-800">
                        <span class="text-gray-700">#<span id="display_order_id"></span></span>
                    </h3>
                    <button type="button" onclick="closeEditModal()"
                        class="text-gray-400 hover:text-red-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form id="editForm" method="POST" class="p-6 space-y-4">
                    @csrf
                    <div class="text-sm text-gray-700">
                        <p class="mb-1">
                            <span id="display_customer_name"
                                class="font-semibold text-gray-900 text-lg text-center"></span>
                        </p>
                    </div>
                    <input type="hidden" id="appointment_id" name="appointment_id">
                    <input type="hidden" id="order_id" name="order_id">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                        <input type="number" id="amount" name="amount"
                            class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-green-300 focus:outline-none"
                            required>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" name="status"
                            class="w-full px-3 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-green-300 focus:outline-none"
                            required>
                            <option value="in_progress">In Progress</option>
                            <option value="ready_to_pick_up">Ready to Pickup</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeEditModal()"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow-sm text-sm">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow text-sm">
                            💾 Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="newOrderModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 sm:px-0 backdrop-blur-sm overflow-y-auto">
        <div class="relative w-full max-w-lg mx-auto mt-20">
            <div
                class="relative bg-white rounded-2xl shadow-lg dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        ➕ New Order
                    </h3>
                    <button type="button" data-modal-hide="newOrderModal"
                        class="text-gray-400 hover:text-gray-900 dark:hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form action="{{ route('order.store') }}" method="POST" class="px-6 py-5 space-y-2">
                    @csrf
                    <input type="hidden" name="appointment_id" id="appointment_id_input" value="">
                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Select
                            Customer</label>
                        <select id="appointment_selector"
                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 focus:ring-green-500 focus:border-green-500 text-sm">
                            <option value="" disabled selected>Choose a customer</option>
                            @foreach ($appointments as $appointment)
                                <option value="{{ $appointment->id }}">{{ $appointment->customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Type of
                                Service</label>
                            <input type="text" id="service_type" readonly
                                class="mt-1 block w-full rounded-md bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white shadow-sm text-sm" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone
                                Number</label>
                            <input type="text" id="phone_number" readonly
                                class="mt-1 block w-full rounded-md bg-gray-100 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-800 dark:text-white shadow-sm text-sm" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Amount</label>
                            <input type="number" name="amount" step="0.01" required placeholder="₱0.00"
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 focus:ring-green-500 focus:border-green-500 text-sm"
                                required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                            <select name="status"
                                class="mt-1 block w-full rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-white shadow-sm focus:ring-green-500 focus:border-green-500 text-sm">
                                <option value="" disabled selected>Select status</option>
                                <option value="in_progress">In Progress</option>
                                <option value="ready_to_pick_up">Ready to Pick Up</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-600">
                        <button data-modal-hide="newOrderModal" type="button"
                            class="px-4 py-2 bg-gray-200 text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 rounded-md text-sm">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-[#046c4e] text-white hover:bg-green-700 rounded-md text-sm shadow-sm">
                            Submit Order
                        </button>
                    </div>
                </form>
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
        function openEditModal(id, amount, status, customerName, formattedOrderId, appointmentId) {
            const form = document.getElementById('editForm');
            const amountInput = document.getElementById('amount');
            const statusSelect = document.getElementById('status');
            const submitBtn = document.querySelector('#editForm button[type="submit"]');

            form.action = `/orders/${id}/update`;
            document.getElementById('order_id').value = id;
            document.getElementById('appointment_id').value = appointmentId;
            amountInput.value = amount;
            statusSelect.value = status;
            document.getElementById('display_customer_name').innerText = customerName;
            document.getElementById('display_order_id').innerText = formattedOrderId;

            const appointmentIdDisplay = document.getElementById('display_appointment_id');
            if (appointmentIdDisplay) {
                appointmentIdDisplay.innerText = appointmentId;
            }

            Array.from(statusSelect.options).forEach(option => option.disabled = false);

            if (status === 'in_progress') {
                statusSelect.querySelector('option[value="in_progress"]').disabled = true;
                amountInput.readOnly = false;
                statusSelect.disabled = false;
                submitBtn.disabled = false;
            } else if (status === 'ready_to_pick_up') {
                statusSelect.querySelector('option[value="in_progress"]').disabled = true;
                amountInput.readOnly = true;
                statusSelect.disabled = false;
                submitBtn.disabled = false;
            } else if (status === 'completed') {
                amountInput.readOnly = true;
                statusSelect.disabled = true;
                submitBtn.disabled = true;
            } else {
                amountInput.readOnly = false;
                statusSelect.disabled = false;
                submitBtn.disabled = false;
            }

            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');

            const amountInput = document.getElementById('amount');
            const statusSelect = document.getElementById('status');
            const submitBtn = document.querySelector('#editForm button[type="submit"]');

            document.getElementById('editForm').reset();
            amountInput.readOnly = false;
            statusSelect.disabled = false;
            submitBtn.disabled = false;
        }
    </script>
    <script>
        const appointmentData = @json($appointmentData);

        document.getElementById('appointment_selector').addEventListener('change', function() {
            const id = this.value;
            const data = appointmentData[id];

            document.getElementById('appointment_id_input').value = id;
            document.getElementById('service_type').value = data.service;
            document.getElementById('phone_number').value = data.phone_number;
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-app-layout>
