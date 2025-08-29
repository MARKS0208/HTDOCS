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

                <h2 class="text-3xl font-bold text-green-800 mb-1">📏 Customer Measurements</h2>
                <p class="text-sm text-gray-500 mb-5">Easily manage and track all gown and suits measurements and
                    preferences.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                    <div
                        class="bg-blue-100 text-blue-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        Custom Suit Creation: <span class="font-bold">{{ $countSuit }}</span>
                    </div>
                    <div
                        class="bg-pink-100 text-pink-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        Custom Gown Creation: <span class="font-bold">{{ $countGown }}</span>
                    </div>
                    <div
                        class="bg-yellow-100 text-yellow-900 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        Design Consultation: <span class="font-bold">{{ $countDesign }}</span>
                    </div>
                    <div
                        class="bg-purple-100 text-purple-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center animate-fade-in transition-transform hover:scale-[1.005]">
                        <span>Fitting Appointment:</span>
                        <span class="font-bold">{{ $countFitting }}</span>
                    </div>

                </div>
            </div>
            <div class="border-2 border-gray-300 rounded-md shadow-md p-6 mt-6">
                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-8">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-green-800">List of Customer's Measurements
                        </h1>
                        <p class="text-sm text-gray-500">Keep track of all customer fitting measurements for accurate
                            gown and suit customization.</p>

                    </div>


                    <div class="flex justify-end">
                        <button onclick="openCustomerDetails('')"
                            class="w-full bg-green-600 hover:bg-green-800 text-white px-4 py-2 rounded-lg shadow transition">
                            ➕ New Measurements
                        </button>
                    </div>

                </div>
                <div class="overflow-x-auto rounded-md border border-gray-200">
                    <table id="example" class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-green-600 text-white uppercase text-xs hidden md:table-header-group">
                            <tr>
                                <th class="px-6 py-4 text-left">Customer Name</th>
                                <th class="px-6 py-4 text-left">Preferred Fabric</th>
                                <th class="px-6 py-4 text-left">Type of Service</th>
                                <th class="px-6 py-4 text-left">Appointment Date</th>
                                <th class="px-6 py-4 text-left">Due Date</th>
                                <th class="px-6 py-4 text-center">
                                    <center>Actions</center>
                                </th>
                            </tr>

                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($measurements as $measurement)
                                <tr class="animate-fade-in transition-transform hover:scale-[1.005]">
                                    <td class="px-6 py-4 font-medium">{{ $measurement->customer_name }}</td>
                                    <td class="px-6 py-4">
                                        {{ $measurement->preferred_fabric }}
                                    </td>
                                    <td class="px-6 py-4"> {{ $measurement->appointment->types_of_service }}</td>
                                    <td class="px-6 py-4"> {{ $measurement->appointment->datetime }}</td>
                                    <td class="px-6 py-4">{{ $measurement->due_date }}</td>

                                    <td class="px-6 py-4 text-center space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                            onclick="viewDetailsModal(this)" data-id="{{ $measurement->id }}">
                                            View
                                        </button>

                                        @if (auth()->user()->user_level === 'Administrator')
                                            <form action="{{ route('measurements.destroy', $measurement->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this measurement?');"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-700 text-sm font-medium">
                                                    Delete
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="customerDetailsModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 sm:px-0 backdrop-blur-sm overflow-y-auto">
        <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto p-4">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-300 p-6 relative">
                <button type="button"
                    class="absolute top-4 right-5 text-gray-400 hover:text-red-500 text-2xl font-bold"
                    onclick="closeCustomerDetails()">&times;</button>
                <h2 class="text-2xl font-bold text-green-800 text-center mb-5">Customer Measurements & Preferences
                </h2>
                <form method="POST" action="{{ route('measurements.store') }}" enctype="multipart/form-data"
                    class="space-y-4 text-sm">
                    @csrf
                    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-medium text-gray-700 mb-1">Customer Name</label>
                            <select name="customer_name" id="customerSelect" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500"
                                onchange="setAppointmentId()">
                                <option value="" disabled selected>-- Select Customer --</option>
                                @foreach ($appointments as $appointment)
                                    <option value="{{ $appointment->customer->name }}"
                                        data-appointment-id="{{ $appointment->id }}">
                                        {{ $appointment->customer->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div><label class="block font-medium text-gray-700">Downpayment</label>
                            <input type="number" name="downpayment" placeholder="₱"
                                class="w-full px-3 py-1 mt-1 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <input type="hidden" name="appointment_id" id="appointmentIdInput">

                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div><label class="block font-medium text-gray-700">Bust (cm)</label>
                            <input type="number" name="bust" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Waist (cm)</label>
                            <input type="number" name="waist" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Hips (cm)</label>
                            <input type="number" name="hips" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Shoulder Width (cm)</label>
                            <input type="number" name="shoulder_width" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Neck (cm)</label>
                            <input type="number" name="neck" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Sleeve Length (cm)</label>
                            <input type="number" name="sleeve_length" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Armhole (cm)</label>
                            <input type="number" name="armhole" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Bicep (cm)</label>
                            <input type="number" name="bicep" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Wrist (cm)</label>
                            <input type="number" name="wrist" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Full Length (cm)</label>
                            <input type="number" name="full_length" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Inseam (cm)</label>
                            <input type="number" name="inseam" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Thigh (cm)</label>
                            <input type="number" name="thigh" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Knee (cm)</label>
                            <input type="number" name="knee" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Calf (cm)</label>
                            <input type="number" name="calf" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Ankle (cm)</label>
                            <input type="number" name="ankle" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="due_date" class="block text-gray-700 font-medium mb-1">Due Date</label>
                            <input type="date" name="due_date" id="due_date"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Preferred Fabric and Color</label>
                            <input type="text" name="preferred_fabric" placeholder="e.g. Silk, Chiffon, Tulle"
                                class="w-full px-3 py-2 border rounded-lg">
                        </div>

                        <div>
                            <label for="design" class="block text-sm font-medium text-gray-700 mb-1">Reference
                                (optional):</label>
                            <input type="file" id="reference_photo" name="reference_photo"
                                class="w-full text-sm text-gray-700
                                file:mr-1 file:py-0.5 file:px-4
                                file:rounded file:border-0
                                file:bg-green-600 file:text-white
                                hover:file:bg-green-700
                                focus:outline-none rounded" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-gray-700">Style Notes</label>
                        <textarea rows="3" name="style_notes" placeholder="e.g. Sweetheart neckline, lace details, A-line silhouette"
                            class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>
                    <div class="flex justify-end pt-4">
                        <button type="button"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg me-2"
                            onclick="closeCustomerDetails()">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                            ✅ Save Details
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="viewDetailsModal" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 sm:px-0 backdrop-blur-sm overflow-y-auto">
        <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto p-4">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-300 p-6 relative">
                <button type="button"
                    class="absolute top-4 right-5 text-gray-400 hover:text-red-500 text-2xl font-bold"
                    onclick="closeViewDetails()">&times;</button>
                <h2 class="text-2xl font-bold text-green-800 text-center mb-5">Customer Measurements Record
                </h2>
                <form method="POST" action="{{ route('measurements.store') }}" enctype="multipart/form-data"
                    class="space-y-4 text-sm">
                    @csrf
                    <div class="grid grid-cols-2 md:grid-cols-2 gap-4">
                        <div>
                            <label for="view_customer_name" class="block font-medium text-gray-700 mb-1">Customer
                                Name</label>
                            <input type="text" name="customer_name" id="view_customer_name"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label for="view_downpayment" class="block font-medium text-gray-700">Downpayment</label>
                            <input type="number" name="downpayment" id="view_downpayment" placeholder="₱"
                                class="w-full px-3 py-1 mt-1 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>

                        <input type="hidden" name="appointment_id" id="appointmentIdInput">

                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div><label class="block font-medium text-gray-700">Bust (cm)</label>
                            <input type="number" name="bust" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Waist (cm)</label>
                            <input type="number" name="waist" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Hips (cm)</label>
                            <input type="number" name="hips" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Shoulder Width (cm)</label>
                            <input type="number" name="shoulder_width" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Neck (cm)</label>
                            <input type="number" name="neck" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Sleeve Length (cm)</label>
                            <input type="number" name="sleeve_length" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Armhole (cm)</label>
                            <input type="number" name="armhole" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Bicep (cm)</label>
                            <input type="number" name="bicep" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Wrist (cm)</label>
                            <input type="number" name="wrist" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Full Length (cm)</label>
                            <input type="number" name="full_length" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Inseam (cm)</label>
                            <input type="number" name="inseam" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Thigh (cm)</label>
                            <input type="number" name="thigh" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Knee (cm)</label>
                            <input type="number" name="knee" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Calf (cm)</label>
                            <input type="number" name="calf" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div><label class="block font-medium text-gray-700">Ankle (cm)</label>
                            <input type="number" name="ankle" inputmode="decimal"
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="due_date" class="block text-gray-700 font-medium mb-1">Due Date</label>
                            <input type="date" name="due_date" id="due_date"
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-1">Preferred Fabric and Color</label>
                            <input type="text" name="preferred_fabric" placeholder="e.g. Silk, Chiffon, Tulle"
                                class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <div>
                            <label for="design" class="block text-sm font-medium text-gray-700 mb-1">Reference
                                (optional):</label>
                            <input type="file" id="reference_photo" name="reference_photo"
                                class="w-full text-sm text-gray-700
                                file:mr-1 file:py-0.5 file:px-4
                                file:rounded file:border-0
                                file:bg-green-600 file:text-white
                                hover:file:bg-green-700
                                focus:outline-none rounded" />
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-gray-700">Style Notes</label>
                        <textarea rows="3" name="style_notes" placeholder="e.g. Sweetheart neckline, lace details, A-line silhouette"
                            class="w-full px-3 py-2 border rounded-lg"></textarea>
                    </div>
                    {{-- <div class="flex justify-end pt-4">
                        <button type="button"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg me-2"
                            onclick="closeViewDetails()">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                            ✅ Save Details
                        </button>
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
    <script>
        function viewDetailsModal(button) {
            const id = button.getAttribute('data-id');

            fetch(`/measurements/${id}`)
                .then(response => response.json())
                .then(data => {
                    console.log('Fetched measurement data:', data);

                    const modal = document.getElementById('viewDetailsModal');

                    modal.querySelector('#view_customer_name').value = data.customer_name || '';
                    modal.querySelector('#view_downpayment').value = data.downpayment || '';
                    modal.querySelector('#appointmentIdInput').value = data.appointment_id || '';

                    modal.querySelector('[name="bust"]').value = data.bust || '';
                    modal.querySelector('[name="waist"]').value = data.waist || '';
                    modal.querySelector('[name="hips"]').value = data.hips || '';
                    modal.querySelector('[name="shoulder_width"]').value = data.shoulder_width || '';
                    modal.querySelector('[name="neck"]').value = data.neck || '';
                    modal.querySelector('[name="sleeve_length"]').value = data.sleeve_length || '';
                    modal.querySelector('[name="armhole"]').value = data.armhole || '';
                    modal.querySelector('[name="bicep"]').value = data.bicep || '';
                    modal.querySelector('[name="wrist"]').value = data.wrist || '';
                    modal.querySelector('[name="full_length"]').value = data.full_length || '';
                    modal.querySelector('[name="inseam"]').value = data.inseam || '';
                    modal.querySelector('[name="thigh"]').value = data.thigh || '';
                    modal.querySelector('[name="knee"]').value = data.knee || '';
                    modal.querySelector('[name="calf"]').value = data.calf || '';
                    modal.querySelector('[name="ankle"]').value = data.ankle || '';
                    modal.querySelector('[name="due_date"]').value = data.due_date || '';
                    modal.querySelector('[name="preferred_fabric"]').value = data.preferred_fabric || '';
                    modal.querySelector('[name="style_notes"]').value = data.style_notes || '';

                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    alert('Unable to load data.');
                });
        }

        function closeViewDetails() {
            document.getElementById('viewDetailsModal').classList.add('hidden');
        }
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    {{-- <script>
        $(document).ready(function() {
            $('#example').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excelHtml5',
                        title: 'Users Report'
                    },
                    {
                        extend: 'pdfHtml5',
                        title: 'Users Report',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    'csvHtml5',
                    'print'
                ]
            });
        });
    </script> --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new DataTable('#example');
        });
    </script>


    <script>
        function openCustomerDetails(name) {
            const header = document.getElementById('customerNameHeader');
            if (header) {
                header.textContent = name ? `Customer Name: ${name}` : '👗 Customer Measurements & Preferences';
            }
            document.getElementById('customerDetailsModal').classList.remove('hidden');
        }

        function closeCustomerDetails() {
            document.getElementById('customerDetailsModal').classList.add('hidden');
        }

        function setAppointmentId() {
            const select = document.getElementById('customerSelect');
            const selectedOption = select.options[select.selectedIndex];
            const appointmentId = selectedOption.getAttribute('data-appointment-id');

            document.getElementById('appointmentIdInput').value = appointmentId;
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
