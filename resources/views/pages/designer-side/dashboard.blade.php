<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 rounded-lg border-gray-300 mt-14">
            <div
                class=" rounded-md shadow-md border-2 border-gray-200 p-6 relative animate-fade-in transition-transform hover:scale-[1.01]">
                <button class="absolute top-4 right-4 text-gray-400 hover:text-green-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                    </svg>
                </button>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-green-800 mb-2 tracking-tight">
                    📊 Dashboard Overview
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mb-2">
                    Quick summary of recent activities and order statistics.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-3">
                <a href="#"
                    class="animate-fade-in transition-transform  hover:scale-[1.01] block p-6  border-2 border-gray-300 rounded-lg shadow-md hover:shadow-md">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-green-100 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M3 3h18M3 8h18M3 13h18M3 18h18"></path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900">Total Orders</h5>
                            <p class="text-gray-500 text-sm">1,234</p>
                        </div>
                    </div>
                </a>
                <a href="#"
                    class=" block p-6  border-2 border-gray-300 rounded-lg shadow-md hover:shadow-md animate-fade-in transition-transform hover:scale-[1.01]">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M8 7V3M16 7V3M4 11h16M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900">Appointments</h5>
                            <p class="text-gray-500 text-sm">327</p>
                        </div>
                    </div>
                </a>
                <a href="#"
                    class="block p-6 border-2 border-gray-300 rounded-lg shadow-md hover:shadow-md animate-fade-in transition-transform hover:scale-[1.01]">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M12 8c-2.5 0-4.5 2-4.5 4.5S9.5 17 12 17s4.5-2 4.5-4.5S14.5 8 12 8z"></path>
                                <path
                                    d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900">Revenue</h5>
                            <p class="text-gray-500 text-sm">₱120,540</p>
                        </div>
                    </div>
                </a>
                <a href="#"
                    class="block p-6 border-2 border-gray-300 rounded-lg shadow-md hover:shadow-md animate-fade-in transition-transform hover:scale-[1.01]">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-pink-100 rounded-full">
                            <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900">Total Gown Designs</h5>
                            <p class="text-gray-500 text-sm">
                                {{ $totalGowns ?? '0' }}
                            </p>
                        </div>
                    </div>
                </a>
            </div>
            <div class=" rounded-lg shadow-md border-gray-300 p-5 mt-4 border-2">
                <h2 class="text-xl font-semibold text-gray-800 mb-4 text-center">Appointment's per
                    Month</h2>
                <canvas id="appointmentsChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById("appointmentsChart").getContext("2d");

            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov",
                        "Dec"
                    ],
                    datasets: [{
                        label: "Appointments",
                        data: [12, 19, 7, 15, 20, 25, 18, 22, 16, 10, 12,
                            30
                        ],
                        backgroundColor: "#046c4e", // Tailwind green-500
                        borderRadius: 8,
                        barThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: "#6b7280" // gray-500
                            }
                        },
                        x: {
                            ticks: {
                                color: "#6b7280"
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: {
                                color: "#6b7280"
                            }
                        }
                    }
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</x-app-layout>
