<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-300 pt-16">
            <div
                class="rounded-md shadow-md border-2 border-gray-300 p-6 relative">
                <button class="absolute top-4 right-4 text-gray-400 hover:text-green-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <h2 class="text-xl sm:text-3xl font-extrabold text-green-800 mb-1 tracking-tight">
                    📅 History Of Appointments
                </h2>
                <p class="text-sm text-gray-500 mb-6">
                    Overview of all your appointment types and booking activity.
                </p>
            </div>
            <div
                class="  rounded-md shadow-md border-2 border-gray-300 p-6 relative  mt-5">
                <table id="example" class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-green-600 text-white uppercase text-xs hidden md:table-header-group">
                        <tr>
                            <th>Customer Name</th>
                            <th>Types Of Service</th>
                            <th>Status</th>
                            <th>Date and Time</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appointments as $appointment)
                            <tr class="animate-fade-in transition-transform hover:scale-[1.005]">
                                <td>{{ $appointment->customer->name }}</td>
                                <td>{{ $appointment->types_of_service }}</td>
                                <td class="uppercase text-xs">{{ $appointment->status }}</td>
                                <td>{{ $appointment->datetime }}</td>
                                <td>{{ $appointment->notes }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new DataTable('#example');
        });
    </script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-app-layout>
