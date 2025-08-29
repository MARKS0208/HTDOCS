<x-app-layout>
    <style>
        #calendar .fc-event {
            color: black !important;
        }

        #calendar .fc-event:hover {
            opacity: 0.9;
            color: black !important;
        }
    </style>
    <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
        <div class="p-1 border-gray-300 pt-16">
            <div class="  rounded-md shadow-md border-2 border-gray-300 p-6 relative">
                <a href="{{ route('appointments.history') }}"
                    class="absolute top-4 right-4 text-gray-400 hover:text-green-700 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15.5A3.5 3.5 0 1 0 12 8.5a3.5 3.5 0 0 0 0 7zm0 0v5m0-5V4" />
                </a>
                </button>
                <h2 class="text-xl sm:text-3xl font-extrabold text-green-800 mb-1 tracking-tight">
                    📅 Appointments Dashboard
                </h2>
                <p class="text-sm text-gray-500 mb-6">
                    Overview of all your appointment types and booking activity.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-2">
                    <div
                        class="bg-blue-100 text-blue-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center  animate-fade-in transition-transform hover:scale-[1.005]">
                        Custom Suit Creation: <span class="font-bold">{{ $countSuit }}</span>
                    </div>
                    <div
                        class="bg-pink-100 text-pink-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center  animate-fade-in transition-transform hover:scale-[1.005]">
                        Custom Gown Creation: <span class="font-bold">{{ $countGown }}</span>
                    </div>
                    <div
                        class="bg-yellow-100 text-yellow-900 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center  animate-fade-in transition-transform hover:scale-[1.005]">
                        Design Consultation: <span class="font-bold">{{ $countDesign }}</span>
                    </div>
                    <div
                        class="bg-purple-100 text-purple-800 px-4 py-3 rounded-xl text-xs sm:text-sm font-semibold shadow-inner flex justify-between items-center  animate-fade-in transition-transform hover:scale-[1.005]">
                        <span>Fitting Appointment:</span>
                        <span class="font-bold">{{ $countFitting }}</span>
                    </div>

                </div>
            </div>
            <div class="border border-gray-300 rounded-lg shadow-md px-4 sm:px-6 md:px-8 py-6 sm:py-8 mt-3">
                <h2 class="text-2xl sm:text-3xl font-semibold text-gray-800 mb-4 text-center">
                    Appointments Schedule
                </h2>
                <div id="calendar" class="w-full overflow-x-auto"></div>
            </div>
            <div id="eventModal"
                class="hidden fixed inset-0 z-50 flex items-center justify-center p-0 m-0 backdrop-blur-sm">
                <div class="relative w-full max-w-md max-h-full">
                    <div class="relative bg-white rounded-lg shadow border border-gray-300">
                        <div class="flex justify-between p-4 border-b rounded-t">
                            <h3 class="text-xl font-semibold text-gray-900">
                                📆 Appointment Details
                            </h3>
                            <button type="button" onclick="closeEventModal()"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="p-6 text-sm text-gray-700 space-y-3">
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 1115 0H4.5z" />
                                    </svg>
                                    Customer:
                                </div>
                                <span id="modalCustomer" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-pink-500" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4.5 4.5h15v15h-15zM6.75 6.75h10.5v10.5h-10.5z" />
                                    </svg>
                                    Product:
                                </div>
                                <span id="modalProduct" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-3-3v6m8-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Type of Service:
                                </div>
                                <span id="modalServiceType" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.657 16.657L13.414 12.414m0 0L9.172 8.172m4.243 4.242L6 6m12 12L6 6" />
                                    </svg>
                                    Branch:
                                </div>
                                <span id="modalBranch" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Status:
                                </div>
                                <span id="modalStatus" class="text-right font-semibold capitalize text-gray-900"></span>
                            </div>
                            <div class="flex items-center justify-between border-b pb-2">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Original:
                                </div>
                                <span id="modalOriginal" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div id="modalRescheduledWrapper"
                                class="flex items-center justify-between border-b pb-2 hidden">
                                <div class="flex items-center gap-2 font-medium text-gray-600">
                                    <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                        stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8v4l3 3m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Rescheduled:
                                </div>
                                <span id="modalRescheduled" class="text-right font-semibold text-gray-900"></span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-gray-500 mt-1" fill="none" stroke="currentColor"
                                    stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 4h16v16H4V4zm4 4v8h8V8H8z" />
                                </svg>
                                <div>
                                    <span class="block font-medium text-gray-600">Notes:</span>
                                    <p id="modalNotes" class="text-gray-800 text-sm mt-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 px-6 pb-4 pt-2">
                            {{-- <button onclick="updateStatus('reschedule')"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 text-xs rounded-lg shadow">
                                🔁 Reschedule
                            </button> --}}
                            <button onclick="updateStatus('accepted')"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 text-xs rounded-lg shadow">
                                ✅ Accept
                            </button>
                            <button onclick="updateStatus('rejected')"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 text-xs rounded-lg shadow">
                                ❌ Reject
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let selectedEventId = null;

        function openEventModal(event) {
            selectedEventId = event.id;

            document.getElementById('modalCustomer').textContent = event.extendedProps.customer_name;
            document.getElementById('modalProduct').textContent = event.extendedProps.product_name;
            document.getElementById('modalBranch').textContent = event.extendedProps.branch;
            document.getElementById('modalStatus').textContent = event.extendedProps.status;
            document.getElementById('modalOriginal').textContent = new Date(event.extendedProps.original).toLocaleString();

            const type = event.extendedProps.types_of_service;
            const typeBadge = document.getElementById('modalServiceType');
            typeBadge.textContent = type;
            typeBadge.className = 'inline-block px-3 py-1 text-sm font-semibold rounded-full text-white';

            switch (type) {
                case 'Fitting Appointment':
                    typeBadge.classList.add('bg-purple-500');
                    break;
                case 'Custom Gown Creation':
                    typeBadge.classList.add('bg-pink-500');
                    break;
                case 'Custom Suit Creation':
                    typeBadge.classList.add('bg-blue-500');
                    break;
                case 'Design Consultation':
                    typeBadge.classList.add('bg-yellow-500', 'text-black');
                    break;
                default:
                    typeBadge.classList.add('bg-green-500');
            }

            const rescheduled = event.extendedProps.rescheduled;
            const reschedWrapper = document.getElementById('modalRescheduledWrapper');
            if (rescheduled) {
                reschedWrapper.classList.remove('hidden');
                document.getElementById('modalRescheduled').textContent = new Date(rescheduled).toLocaleString();
            } else {
                reschedWrapper.classList.add('hidden');
            }

            document.getElementById('modalNotes').textContent = event.extendedProps.notes || 'None';
            document.getElementById('eventModal').classList.remove('hidden');
        }

        function closeEventModal() {
            document.getElementById('eventModal').classList.add('hidden');
        }

        function updateStatus(status) {
            if (!selectedEventId) {
                alert('No appointment selected.');
                return;
            }

            fetch(`/appointments/${selectedEventId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        status
                    })
                })
                .then(async (response) => {
                    if (!response.ok) {
                        const text = await response.text();
                        throw new Error(text);
                    }
                    return response.json();
                })
                .then(data => {
                    alert(data.message || 'Status updated successfully.');
                    window.calendar.refetchEvents(); // refresh events
                    closeEventModal();
                })
                .catch(err => {
                    console.error(err);
                    alert('Failed to update status.');
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                events: '/appointments/events',
                eventClick: function(info) {
                    openEventModal(info.event);
                },
                eventDidMount: function(info) {
                    const type = info.event.extendedProps.types_of_service;
                    const el = info.el;

                    let bgColor = '#34d399'; // default green

                    if (type === 'Fitting Appointment') {
                        bgColor = '#a78bfa'; // purple
                    } else if (type === 'Custom Gown Creation') {
                        bgColor = '#f472b6'; // pink
                    } else if (type === 'Custom Suit Creation') {
                        bgColor = '#60a5fa'; // blue
                    } else if (type === 'Design Consultation') {
                        bgColor = '#facc15'; // yellow
                        el.style.color = '#000';
                    }

                    el.style.backgroundColor = bgColor;
                    el.style.border = 'none';
                    el.style.borderRadius = '6px';
                    el.style.padding = '4px 6px';
                    el.style.fontSize = '0.875rem';
                    el.style.color = el.style.color || 'white';
                }
            });
            calendar.render();

            // Store globally for access in updateStatus
            window.calendar = calendar;
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
</x-app-layout>
