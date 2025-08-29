<x-app-layout>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab] min-h-screen">
        <div class="p-1 rounded-lg border-gray-300 mt-14">
            <div
                class=" rounded-md shadow-md border-2 border-gray-200 p-6 relative">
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
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                <a href="{{ route('order.management') }}"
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
                            @foreach ($ordersPerBranch as $data)
                                <p class="text-gray-500 text-sm">{{ $data->total_orders }}</p>
                            @endforeach
                        </div>
                    </div>
                </a>
                <a href="{{ route('appointments.appointments') }}"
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
                            <p class="text-gray-500 text-sm">{{ $totalAppointments }}</p>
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
                            <p class="text-gray-500 text-sm">₱{{ number_format($totalRevenue, 2) }}</p>
                        </div>
                    </div>
                </a>
                <a href="{{ route('users.management') }}"
                    class="block p-6 border-2 border-gray-300 rounded-lg shadow-md hover:shadow-md animate-fade-in transition-transform hover:scale-[1.01]">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-purple-100 rounded-full">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M16 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zM8 11c1.104 0 2-.896 2-2S9.104 7 8 7 6 7.896 6 9s.896 2 2 2zm8 2c-2.667 0-8 1.333-8 4v1h16v-1c0-2.667-5.333-4-8-4zM8 13c-2.667 0-8 1.333-8 4v1h8v-1c0-.667.267-1.267.733-1.733C8.267 14.267 8 13.667 8 13z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold text-gray-900">Total Users</h5>
                            <p class="text-gray-500 text-sm">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </a>

            </div>
            <div class="rounded-lg shadow-md border-gray-300 p-5 mt-4 border-2">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Monthly Appointment Summary</h2>
                <div class="relative w-full" style="height: 400px;">
                    <canvas id="appointmentsChart" class="absolute top-0 left-0 w-full h-full"></canvas>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        document.addEventListener("DOMContentLoaded", async function() {
            const response = await fetch("{{ url('/appointments/chart-data') }}");
            const chartData = await response.json();

            const currentMonth = new Date().getMonth(); // 0-based

            const ctx = document.getElementById("appointmentsChart").getContext("2d");

            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: chartData.labels,
                    datasets: chartData.datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            stacked: false,
                            ticks: {
                                color: (ctx) => ctx.index === currentMonth ? "#1e3a8a" : "#6b7280",
                                font: (ctx) => ({
                                    weight: ctx.index === currentMonth ? "bold" : "normal",
                                    size: ctx.index === currentMonth ? 14 : 12
                                })
                            },
                            grid: {
                                display: false
                            }
                        },
                        y: {
                            beginAtZero: true,
                            stacked: false,
                            title: {
                                display: true,
                                text: 'Total Appointments',
                                color: '#374151',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            ticks: {
                                color: "#6b7280"
                            },
                            grid: {
                                color: "#e5e7eb"
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: "#4b5563",
                                boxWidth: 16,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.formattedValue}`;
                                }
                            }
                        },
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            color: '#111827',
                            font: {
                                weight: 'bold',
                                size: 10
                            },
                            formatter: Math.round
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        });
    </script>
</x-app-layout>
