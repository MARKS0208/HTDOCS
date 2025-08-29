<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Yalong's Gown Creation</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .brand-font {
            font-family: 'Great Vibes', cursive;
        }

        .body-font {
            font-family: 'Poppins', sans-serif;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #4a7043;
            border-radius: 4px;
        }

        html {
            scroll-padding-top: 80px;
            scroll-behavior: smooth;
        }

        .animate-fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hover-scale {
            transition: transform 0.3s ease;
        }

        .hover-scale:hover {
            transform: scale(1.05);
        }
    </style>
</head>

<body class="body-font text-gray-800 bg-gray-50">
    <div id="loader"
        class="fixed inset-0 bg-white z-[9999] flex items-center justify-center transition-opacity duration-500">
        <div class="flex flex-col items-center">
            <div class="animate-spin rounded-full h-14 w-14 border-4 border-green-700 border-t-transparent mb-4"></div>
            <p class="text-green-800 font-semibold text-lg">Crafting Elegance...</p>
        </div>
    </div>
    <nav class="bg-[#CDEBCB] px-4 py-4 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="#" class="text-4xl text-green-700 brand-font font-semibold">YGC</a>
            <button data-collapse-toggle="mobile-menu" type="button"
                class="md:hidden text-green-700 hover:bg-green-200 p-2 rounded-lg" aria-controls="mobile-menu"
                aria-expanded="false">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="hidden md:flex items-center space-x-8 text-sm text-green-800 uppercase font-medium">
                <a href="#about" class="hover:text-green-600 transition">About</a>
                <a href="#services" class="hover:text-green-600 transition">Services</a>
                <a href="#collection" class="hover:text-green-600 transition">Collection</a>
                <a href="#contact" class="hover:text-green-600 transition">Contact</a>
                <a href="#" data-modal-target="appointmentModal" data-modal-toggle="appointmentModal"
                    class="bg-green-700 text-white px-4 py-2 rounded-full hover:bg-green-800 transition">Book Now</a>
            </div>
            <div class="md:hidden hidden w-full absolute top-16 left-0 bg-[#CDEBCB] shadow-md" id="mobile-menu">
                <div class="px-4 py-4 space-y-3 text-green-800 text-lg font-medium">
                    <a href="#about" class="block hover:text-green-600">About</a>
                    <a href="#services" class="block hover:text-green-600">Services</a>
                    <a href="#collection" class="block hover:text-green-600">Collection</a>
                    <a href="#contact" class="block hover:text-green-600">Contact</a>
                    <a href="#" data-modal-target="appointmentModal" data-modal-toggle="appointmentModal"
                        class="block bg-green-700 text-white px-4 py-2 rounded-full hover:bg-green-800">Book Now</a>
                </div>
            </div>
        </div>
    </nav>
    <section id="home" class="w-full min-h-screen hero-bg py-16 lg:py-24 flex items-center">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center px-6 sm:px-10 gap-12 hero-content">
            <div class="w-full lg:w-1/2 text-center lg:text-left">
                <h1
                    class="text-4xl sm:text-5xl lg:text-6xl brand-font text-green-900 mb-6 leading-tight drop-shadow-lg animate-fade-in">
                    Yalong’s Gown Creation
                </h1>
                <p class="text-gray-800 sm:text-lg lg:text-xl font-light px-5 mb-8">
                    Transform your vision into reality with our exquisite gown and suit designs.<br
                        class="hidden sm:block" />
                    <small class="text-gray-700">Discover elegance with our curated collection, available for rent or
                        custom creation at affordable prices.</small>
                </p>
                <div class="flex justify-center lg:justify-start gap-4">
                    <a href="#collection"
                        class="inline-block bg-green-700 hover:bg-green-800 text-white font-semibold text-sm sm:text-base px-8 py-3 rounded-full shadow-lg transition duration-300">
                        Explore Collection
                    </a>

                </div>
            </div>
            <div class="w-full lg:w-1/2 flex justify-center">
                <img src="{{ asset('storage/images/yalongbg.png') }}" alt="Bridal Illustration"
                    class="max-w-full h-auto object-contain drop-shadow-xl rounded-2xl animate-slide-in" />
            </div>
        </div>
    </section>
    <section id="about" class="py-20 bg-gradient-to-b from-[#fdf2f8] to-[#fbcfe8] px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-12">
            <div class="lg:w-1/2 animate-fade-in">
                <img src="{{ asset('storage/images/img14.png') }}" alt="About Yalong"
                    class="w-full h-auto object-cover rounded-xl shadow-lg hover-scale" loading="lazy" />
            </div>
            <div class="lg:w-1/2 text-center lg:text-left">
                <h2 class="text-5xl brand-font text-green-800 mb-6">Our Story</h2>
                <p class="text-gray-700 text-lg leading-relaxed">
                    At Yalong’s Gown Creation, we weave dreams into reality with every stitch. Our atelier is a
                    sanctuary of elegance, where bespoke craftsmanship meets timeless design. From custom gowns to
                    tailored suits, we are dedicated to creating pieces that celebrate individuality and sophistication.
                    Let us bring your vision to life with unparalleled artistry.
                </p>
            </div>
        </div>
    </section>
    <section id="services" class="py-20 bg-green-50 px-4 sm:px-6 lg:px-8 min-h-screen">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-5xl brand-font text-green-800 mb-12">Our Craftsmanship</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl hover-scale transition-all duration-300">
                    <svg class="w-12 h-12 mx-auto text-green-700 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M15 4V2m-6 2V2m6 2a6 6 0 016 6v2.5a1.5 1.5 0 01-3 0V10a3 3 0 10-6 0v8.5a1.5 1.5 0 01-3 0V10a6 6 0 016-6z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-green-900 mb-2">Bespoke Tailoring</h3>
                    <p class="text-gray-600 text-sm">Crafted to your unique measurements for a flawless fit.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl hover-scale transition-all duration-300">
                    <svg class="w-12 h-12 mx-auto text-green-700 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4.75 4.75a4.75 4.75 0 017.55 3.375A4.75 4.75 0 1112.5 19.25a4.75 4.75 0 01-7.75-3.375A4.75 4.75 0 014.75 4.75z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-green-900 mb-2">Luxury Fabrics</h3>
                    <p class="text-gray-600 text-sm">Handpicked materials from the world’s finest sources.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl hover-scale transition-all duration-300">
                    <svg class="w-12 h-12 mx-auto text-green-700 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8.25 15.75L15.75 8.25m0 0v3.75m0-3.75h-3.75M12 21.75a9.75 9.75 0 100-19.5 9.75 9.75 0 000 19.5z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-green-900 mb-2">Precision Alterations</h3>
                    <p class="text-gray-600 text-sm">Expert adjustments for a perfect silhouette.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl hover-scale transition-all duration-300">
                    <svg class="w-12 h-12 mx-auto text-green-700 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 6.75a5.25 5.25 0 015.25 5.25v2.25a5.25 5.25 0 11-10.5 0V12A5.25 5.25 0 0112 6.75z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-green-900 mb-2">Virtual Consultations</h3>
                    <p class="text-gray-600 text-sm">Design your dream piece from anywhere.</p>
                </div>
            </div>
        </div>
    </section>
    <section id="collection"
        class="py-20 bg-gradient-to-b from-[#fdf2f8] to-[#fbcfe8] px-4 sm:px-6 lg:px-8 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-5xl brand-font text-green-800 text-center mb-12">Our Masterpieces</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 masonry">
                @foreach (['c.jpg', 'blue.jpg', 'pink.jpg', 'b.jpg', 'g.jpg', 'w.jpg', 'e.jpg', 'h.jpg'] as $index => $image)
                    <div class="rounded-xl overflow-hidden shadow-lg bg-white group hover-scale">
                        <div class="relative">
                            <img src="{{ asset('storage/images/' . $image) }}"
                                alt="Collection Item {{ $index + 1 }}"
                                data-modal-target="imageModal{{ $index }}"
                                data-modal-toggle="imageModal{{ $index }}"
                                class="w-full h-[300px] object-contain group-hover:scale-105 transition-transform duration-300"
                                loading="lazy" />
                            <div
                                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <div class="text-white text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-6 0l-4.553 2.276A1 1 0 013 15.382V8.618a1 1 0 011.447-.894L9 10m6 0l-6 4m0-4l6 4" />
                                    </svg>
                                    <p class="text-sm font-medium">View Design</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="imageModal{{ $index }}" tabindex="-1"
                        class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
                        <div class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl">
                            <button type="button"
                                class="absolute top-2 right-2 text-gray-600 hover:text-white bg-gray-200 hover:bg-red-600 rounded-full p-2 transition"
                                data-modal-hide="imageModal{{ $index }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <div class="p-4">
                                <img src="{{ asset('storage/images/' . $image) }}" alt="Gown Preview"
                                    class="w-full max-h-[70vh] object-contain rounded-lg mb-4" />
                                <div class="text-center">
                                    <a href="#"
                                        class="inline-block px-6 py-2 text-sm font-semibold text-white bg-green-700 hover:bg-green-800 rounded-lg transition">Book
                                        This Design</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section id="contact" class="py-20 bg-green-50 px-4 sm:px-6 lg:px-8 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-5xl brand-font text-green-800 text-center mb-12">Visit Our Locations</h2>
            <div class="flex justify-center space-x-4 mb-8">
                <button onclick="switchLocation('soler')"
                    class="category-tab bg-white border border-green-500 text-green-700 px-4 py-2 rounded-full font-semibold hover:bg-green-100 active">Soler
                    Binondo</button>
                <button onclick="switchLocation('pandi')"
                    class="category-tab bg-white border border-green-500 text-green-700 px-4 py-2 rounded-full font-semibold hover:bg-green-100">Pandi
                    Depot</button>
                <button onclick="switchLocation('gracepark')"
                    class="category-tab bg-white border border-green-500 text-green-700 px-4 py-2 rounded-full font-semibold hover:bg-green-100">Grace
                    Park</button>
            </div>
            <div id="category-soler" class="category-content">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-2xl font-semibold text-green-800 mb-4">Stall LGC 03 168 Shopping Mall</h3>
                        <p class="text-gray-600 mb-2">Soler St, Binondo, Manila</p>
                        <p class="text-gray-600 mb-2">0991 234 5678</p>
                        <p class="text-gray-600 mb-4">yalonggowncreation@gmail.com</p>
                        <a href="https://maps.google.com/?q=168+Mall+Binondo+Manila" target="_blank"
                            class="inline-block bg-green-700 text-white px-6 py-3 rounded-full hover:bg-green-800 transition">View
                            on Google Maps</a>
                    </div>
                    <div>
                        <iframe src="https://www.google.com/maps?q=168+Shopping+Mall+Soler+St+Manila&output=embed"
                            class="w-full h-96 rounded-xl shadow-lg" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div id="category-pandi" class="category-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-2xl font-semibold text-green-800 mb-4">Stall C9 Disensyo Pandi Wedding Depot
                        </h3>
                        <p class="text-gray-600 mb-2">Pandi, Bulacan</p>
                        <p class="text-gray-600 mb-2">0991 234 5678</p>
                        <p class="text-gray-600 mb-4">yalonggowncreation@gmail.com</p>
                        <a href="https://maps.google.com/?q=Disensyo+Pandi+Wedding+Depot" target="_blank"
                            class="inline-block bg-green-700 text-white px-6 py-3 rounded-full hover:bg-green-800 transition">View
                            on Google Maps</a>
                    </div>
                    <div>
                        <iframe src="https://www.google.com/maps?q=Disensyo+Pandi+Wedding+Depot&output=embed"
                            class="w-full h-96 rounded-xl shadow-lg" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div id="category-gracepark" class="category-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                    <div>
                        <h3 class="text-2xl font-semibold text-green-800 mb-4">Grace Park</h3>
                        <p class="text-gray-600 mb-2">Bagong Barrio, Grace Park, Caloocan</p>
                        <p class="text-gray-600 mb-2">0991 234 5678</p>
                        <p class="text-gray-600 mb-4">yalonggowncreation@gmail.com</p>
                        <a href="https://maps.google.com/?q=Grace+Park+Caloocan" target="_blank"
                            class="inline-block bg-green-700 text-white px-6 py-3 rounded-full hover:bg-green-800 transition">View
                            on Google Maps</a>
                    </div>
                    <div>
                        <iframe src="https://www.google.com/maps?q=Grace+Park+Caloocan&output=embed"
                            class="w-full h-96 rounded-xl shadow-lg" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="appointmentModal" tabindex="-1" aria-hidden="true"
        class="fixed inset-0 z-50 hidden bg-black/50 backdrop-blur-sm flex items-center justify-center">
        <div class="relative w-full max-w-lg p-6 bg-white rounded-xl shadow-2xl">
            <button type="button" class="absolute top-4 right-4 text-gray-500 hover:text-red-500 text-2xl"
                data-modal-hide="appointmentModal">&times;</button>
            <h2 class="text-3xl brand-font text-green-800 text-center mb-6">Schedule Your Appointment</h2>
            <form class="space-y-4" method="POST" enctype="multipart/form-data">
                <div>
                    <label for="service" class="block text-sm font-medium text-gray-700">Service</label>
                    <select id="service" name="service" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400">
                        <option value="">-- Select a Service --</option>
                        <option value="Custom Suit Creation">Custom Suit Creation</option>
                        <option value="Custom Gown Creation">Custom Gown Creation</option>
                        <option value="Design Consultation">Design Consultation</option>
                        <option value="Fitting Appointment">Fitting Appointment</option>
                    </select>
                </div>
                <div>
                    <label for="branch" class="block text-sm font-medium text-gray-700">Nearest Branch</label>
                    <select id="branch" name="branch" required
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400">
                        <option value="" disabled selected>-- Select a branch --</option>
                        <option value="Stall LGC 03 168 Shopping Mall Soler">Stall LGC 03 168 Shopping Mall Soler
                        </option>
                        <option value="Stall C9 Disensyo Pandi Wedding Depot">Stall C9 Disensyo Pandi Wedding Depot
                        </option>
                        <option value="Grace Park St Bagong Barrio Pandi Bulacan">Grace Park St Bagong Barrio Pandi
                            Bulacan</option>
                    </select>
                </div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date &
                    Time</label>
                <input type="datetime-local" name="datetime" required
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white" />
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea id="notes" name="notes" rows="4"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                        placeholder="e.g., Prefer navy blue, slim fit..."></textarea>
                </div>
                {{-- <div>
                    <label for="design" class="block text-sm font-medium text-gray-700">Design (Optional)</label>
                    <input type="file" id="design" name="design"
                        class="w-full text-sm text-gray-700 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:bg-green-600 file:text-white hover:file:bg-green-700" />
                </div> --}}
                <div class="text-right">
                    @auth
                        <button type="submit"
                            class="bg-green-700 text-white px-6 py-2 rounded-full hover:bg-green-800 transition">Book
                            Now</button>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-green-700 text-white px-6 py-2 rounded-full hover:bg-green-800 transition">Login to
                            Book</a>
                    @endauth
                </div>
            </form>
        </div>
    </div>
    <footer class="bg-[#CDEBCB] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h2 class="text-3xl brand-font text-green-800 mb-4">Yalong’s Gown Creation</h2>
                    <p class="text-sm text-green-800">Crafting elegance, one stitch at a time.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-green-800 mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-green-800">
                        <li><a href="#about" class="hover:text-green-600">About</a></li>
                        <li><a href="#services" class="hover:text-green-600">Services</a></li>
                        <li><a href="#collection" class="hover:text-green-600">Collection</a></li>
                        <li><a href="#contact" class="hover:text-green-600">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-green-800 mb-4">Stay Connected</h3>
                    <form class="flex">
                        <input type="email" placeholder="Enter your email"
                            class="w-full px-4 py-2 rounded-l-md text-sm border border-gray-300 focus:ring-green-400 focus:border-green-400">
                        <button type="submit"
                            class="bg-green-700 text-white px-4 py-2 rounded-r-md hover:bg-green-800">Subscribe</button>
                    </form>
                    <div class="flex space-x-4 mt-4">
                        <a href="https://web.facebook.com/yalongbridal" target="_blank"
                            class="text-green-800 hover:text-green-600">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M22 12a10 10 0 10-11.5 9.9v-7H8v-3h2.5v-2.3c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4H15c-1.2 0-1.6.8-1.6 1.6V12H17l-.5 3h-2v7A10 10 0 0022 12z" />
                            </svg>
                        </a>
                        <a href="https://instagram.com/yourpage" target="_blank"
                            class="text-green-800 hover:text-green-600">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .3 2.5.5a5 5 0 011.8 1.2c.5.5.9 1.1 1.2 1.8.2.5.4 1.3.5 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 2-.5 2.5a5 5 0 01-1.2 1.8c-.5.5-1.1.9-1.8 1.2-.5.2-1.3.4-2.5.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.3-2.5-.5a5 5 0 01-1.8-1.2 5 5 0 01-1.2-1.8c-.2-.5-.4-1.3-.5-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-2 .5-2.5a5 5 0 011.2-1.8 5 5 0 011.8-1.2c.5-.2 1.3-.4 2.5-.5C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.2 0 6.9.1 5.6.2 4.4.5 3.5.9A7.2 7.2 0 00.9 3.5c-.4.9-.7 2.1-.8 3.4C0 8.2 0 8.7 0 12s0 3.8.1 5.1c.1 1.3.4 2.5.8 3.4.4.9 1 1.7 1.7 2.4.7.7 1.5 1.3 2.4 1.7.9.4 2.1.7 3.4.8 1.3.1 1.8.1 5.1.1s3.8 0 5.1-.1c1.3-.1 2.5-.4 3.4-.8a7.2 7.2 0 002.4-1.7c.7-.7 1.3-1.5 1.7-2.4.4-.9.7-2.1.8-3.4.1-1.3.1-1.8.1-5.1s0-3.8-.1-5.1c-.1-1.3-.4-2.5-.8-3.4a7.2 7.2 0 00-1.7-2.4c-.7-.7-1.5-1.3-2.4-1.7-.9-.4-2.1-.7-3.4-.8C15.8 0 15.3 0 12 0zM12 5.8a6.2 6.2 0 016.2 6.2A6.2 6.2 0 0112 18.2 6.2 6.2 0 015.8 12 6.2 6.2 0 0112 5.8m0-2.1a8.3 8.3 0 100 16.6 8.3 8.3 0 000-16.6zM18.4 4.6a1.4 1.4 0 110 2.8 1.4 1.4 0 010-2.8z" />
                            </svg>
                        </a>
                        <a href="https://tiktok.com/@yourpage" target="_blank"
                            class="text-green-800 hover:text-green-600">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12.5 2a1 1 0 011-1h3.75a.75.75 0 01.75.75v2.16a4.68 4.68 0 003.5 1.57.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 7.47 7.47 0 01-3.5-.88V17a5.5 5.5 0 11-5.5-5.5.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 2 2 0 102-2V2z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="text-center text-sm text-green-800 mt-8 border-t border-green-600 pt-4">
                &copy; 2025 Yalong’s Gown Creation. All rights reserved.
            </div>
        </div>
    </footer>
    <button id="backToTopBtn"
        class="fixed bottom-6 right-6 z-50 bg-green-700 text-white p-4 rounded-full shadow-xl hover:bg-green-800 transition-all duration-300 opacity-0 invisible"
        onclick="window.scrollTo({ top: 0, behavior: 'smooth' });" aria-label="Back to top">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <script>
        function switchLocation(category) {
            document.querySelectorAll('.category-tab').forEach(tab => {
                tab.classList.remove('active', 'bg-green-100');
            });
            document.querySelectorAll('.category-content').forEach(content => {
                content.classList.add('hidden');
            });

            document.querySelector(`#tab-${category}`)?.classList.add('active', 'bg-green-100');
            document.getElementById(`category-${category}`).classList.remove('hidden');
        }
    </script>
    <script>
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.classList.add('opacity-0');
            setTimeout(() => loader.style.display = 'none', 500);
        });
        const backToTopBtn = document.getElementById('backToTopBtn');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.remove('opacity-0', 'invisible');
                backToTopBtn.classList.add('opacity-100', 'visible');
            } else {
                backToTopBtn.classList.add('opacity-0', 'invisible');
                backToTopBtn.classList.remove('opacity-100', 'visible');
            }
        });
        const carouselItems = document.querySelectorAll('.carousel-item');
        let currentItem = 0;

        function showNextItem() {
            carouselItems[currentItem].classList.remove('opacity-100');
            carouselItems[currentItem].classList.add('opacity-0');
            currentItem = (currentItem + 1) % carouselItems.length;
            carouselItems[currentItem].classList.remove('opacity-0');
            carouselItems[currentItem].classList.add('opacity-100');
        }
        setInterval(showNextItem, 5000);
    </script>
