   <nav class="fixed top-0 z-50 w-full bg-[#CDEBCB] border-b border-gray-200">
       <div class="px-3 py-3 lg:px-5 lg:pl-3">
           <div class="flex items-center justify-between">
               <div class="flex items-center justify-start rtl:justify-end">

                   <a href="{{ route('dashboard.customer') }}" class="flex ms-2 md:me-24">

                       <span
                           class="self-center text-xl font-semibold sm:text-3xl whitespace-nowrap text-gray-700 brand-font">Yalong's
                           Gown Creation</span>
                   </a>
               </div>

               <div class="flex items-center">
                   <div class="flex items-center ms-3">
                       <div class="flex items-center space-x-2 sm:space-x-5 justify-end">
                           <div class="hidden sm:flex items-center space-x-2 sm:space-x-5 justify-end">
                               <!-- Notifications -->
                               {{-- <button title="Notifications" class="relative hover:text-green-600 text-gray-700">
                                   <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                       viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M15 17h5l-1.405-1.405A2 2 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 00-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1" />
                                   </svg>
                                   <span
                                       class="absolute -top-1 -right-1 text-xs bg-red-600 text-white rounded-full px-1.5">3</span>
                               </button> --}}

                               <!-- Appointments -->
                               {{-- <a href="#" data-modal-target="appointmentModal"
                                   data-modal-toggle="appointmentModal" title="Appointments"
                                   class="hover:text-green-600 text-gray-700">
                                   <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                       viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                   </svg>
                               </a> --}}

                               <!-- Cart -->
                               {{-- <a href="#" title="Cart" class="relative hover:text-green-600 text-gray-700">
                                   <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                       viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13m-11.5 0a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 102 0 1 1 0 00-2 0z" />
                                   </svg>
                               </a> --}}

                               <!-- Virtual Room -->
                               {{-- <a href="#" title="Virtual Room" class="hover:text-green-600 text-gray-700 mr-10">
                                   <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                                       viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round"
                                           d="M20 7.5L12 3 4 7.5M4 7.5v9l8 4.5 8-4.5v-9M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                                   </svg>
                               </a> --}}
                           </div>

                           <div>
                               <button type="butto
                                class="flex text-sm bg-gray-800
                                   rounded-full focus:ring-4 focus:ring-gray-300" aria-expanded="false"
                                   data-dropdown-toggle="dropdown-user">
                                   <span class="sr-only">Open user menu</span>
                                   <img class="w-8 h-8 rounded-full" src="{{ asset('storage/images/user.png') }}"
                                       alt="user photo">
                               </button>
                           </div>
                           <div class="z-50 hidden my-4 text-base list-none bg-white divide-y divide-gray-100 rounded-sm shadow-sm"
                               id="dropdown-user">
                               <div class="px-4 py-3" role="none">
                                   <p class="text-sm text-gray-900" role="none">
                                       {{ Auth::user()->name }}
                                   </p>
                                   <p class="text-sm font-medium text-gray-900 truncate" role="none">
                                       {{ Auth::user()->email }}
                                   </p>
                               </div>
                               <ul class="py-1 space-y-1" role="none">
                                   <!-- Notifications -->
                                   <li>
                                       <a href="#"
                                           class="flex items-center sm:hidden px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                           <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                               stroke-width="2" viewBox="0 0 24 24">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                   d="M15 17h5l-1.405-1.405A2 2 0 0118 14.158V11a6 6 0 00-4-5.659V5a2 2 0 00-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 01-6 0v-1" />
                                           </svg>
                                           Notifications
                                       </a>
                                   </li>
                                   <!-- Appointments -->
                                   <li>
                                       <a href="#" data-modal-target="appointmentModal"
                                           data-modal-toggle="appointmentModal"
                                           class="flex items-center sm:hidden px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                           <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                               stroke-width="2" viewBox="0 0 24 24">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                   d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                           </svg>
                                           Appointments
                                       </a>
                                   </li>
                                   <!-- Cart -->
                                   <li>
                                       <a href="#"
                                           class="flex items-center px-4 sm:hidden py-2 text-sm text-gray-700 hover:bg-gray-100">
                                           <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                               stroke-width="2" viewBox="0 0 24 24">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                   d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13m-11.5 0a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 102 0 1 1 0 00-2 0z" />
                                           </svg>
                                           Cart
                                       </a>
                                   </li>
                                   <!-- Virtual Room -->
                                   <li>
                                       <a href="#"
                                           class="flex items-center sm:hidden px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                           <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor"
                                               stroke-width="2" viewBox="0 0 24 24">
                                               <path stroke-linecap="round" stroke-linejoin="round"
                                                   d="M20 7.5L12 3 4 7.5M4 7.5v9l8 4.5 8-4.5v-9M12 12l8-4.5M12 12v9M12 12L4 7.5" />
                                           </svg>
                                           Virtual Room
                                       </a>
                                   </li>
                               </ul>

                               <!-- Profile + Logout -->
                               <ul class="py-1 border-t border-gray-100" role="none">
                                   <li>
                                       <a href="{{ route('profile.edit') }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                           role="menuitem">Profile</a>
                                   </li>
                                   <li>
                                       <form method="POST" action="{{ route('logout') }}" class="block">
                                           @csrf
                                           <button type="submit"
                                               class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100"
                                               role="menuitem">
                                               Sign out
                                           </button>
                                       </form>
                                   </li>
                               </ul>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </nav>
   <!-- Appointment Modal -->
   {{-- <div id="appointmentModal" tabindex="-1" aria-hidden="true"
       class="hidden fixed inset-0 z-50 flex items-center justify-center backdrop-blur-sm">
       <div class="relative w-full max-w-lg p-4">
           <div class="bg-white rounded-xl shadow-lg p-6 relative">

               <!-- Close button -->
               <button type="button" class="absolute top-3 right-4 text-gray-500 hover:text-red-500 text-2xl"
                   data-modal-hide="appointmentModal">&times;</button>

               <h2 class="text-2xl font-bold text-green-800 text-center mb-5">Schedule Appointment</h2>

               <form class="space-y-4" method="POST" enctype="multipart/form-data">
                   <!-- Service Selection -->
                   <div>
                       <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Select
                           Service:</label>
                       <select id="service" name="service" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:ring-green-400 focus:border-green-400">
                           <option value="">-- Choose a Service --</option>
                           <option value="Custom Suit Creation">Custom Suit Creation</option>
                           <option value="Custom Gown Creation">Custom Gown Creation</option>
                           <option value="Design Consultation">Design Consultation</option>
                           <option value="Fitting Appointment">Fitting Appointment</option>
                       </select>
                   </div>
                   <!-- Nearest Branch Dropdown (Add below) -->
                   <div class="mt-4">
                       <label for="branch" class="block text-sm font-medium text-gray-700 mb-1">Select Nearest
                           Branch:</label>
                       <select id="branch" name="branch" required
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm bg-white focus:ring-green-400 focus:border-green-400">
                           <option value="">-- Choose a Branch --</option>
                           <option value="Quezon City - Yalong St.">Quezon City - Yalong St.</option>
                           <option value="Makati - Fashion Ave.">Makati - Fashion Ave.</option>
                           <option value="Taguig - Style District">Taguig - Style District</option>
                           <option value="Manila - Central Branch">Manila - Central Branch</option>
                       </select>
                   </div>

                   <!-- Fabric Dropdown -->
                   <div>
                       <label for="fabric" class="block text-sm font-medium text-gray-700 mb-1">Fabric:</label>
                       <select id="fabric" name="fabric"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                           required>
                           <option value="">-- Choose --</option>
                           <option value="Silk">Silk</option>
                           <option value="Satin">Satin</option>
                           <option value="Lace">Lace</option>
                           <option value="Tulle">Tulle</option>
                           <option value="Linen">Linen</option>
                           <option value="Wool">Wool</option>
                       </select>
                   </div>

                   <!-- Date -->
                   <div>
                       <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Date:</label>
                       <input type="date" id="date" name="date"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                           required />
                   </div>

                   <!-- Time -->
                   <div>
                       <label for="time" class="block text-sm font-medium text-gray-700 mb-1">Time:</label>
                       <input type="time" id="time" name="time"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                           required />
                   </div>

                   <!-- Notes -->
                   <div>
                       <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes:</label>
                       <textarea id="notes" name="notes" rows="3"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                           placeholder="e.g. Prefer navy blue, slim fit..."></textarea>
                   </div>

                   <!-- Upload Design -->
                   <div>
                       <label for="design" class="block text-sm font-medium text-gray-700 mb-1">Design
                           (optional):</label>
                       <input type="file" id="design" name="design"
                           class="w-full text-sm px-4 text-gray-700 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-green-600 file:text-white hover:file:bg-green-700" />
                   </div>

                   <!-- Submit -->
                   <div class="text-right mt-4">
                       @auth
                           <!-- Show the actual submit button if logged in -->
                           <button type="submit"
                               class="bg-green-600 text-white px-5 py-2 rounded-md shadow hover:bg-green-700 transition text-sm">
                               Book Now
                           </button>
                       @else
                           <!-- Redirect guest users to register -->
                           <a href="{{ route('register') }}"
                               class="bg-green-500 text-white px-5 py-2 rounded-md shadow hover:bg-green-600 transition text-sm inline-block">
                               Register to Book
                           </a>
                       @endauth
                   </div>

               </form>
           </div>
       </div>
   </div> --}}
