<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;600&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .brand-font {
            font-family: 'Great Vibes', cursive;
        }

        ::-webkit-scrollbar {
            display: none;
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<div id="loader"
    class="fixed inset-0 bg-white z-[9999] flex items-center justify-center transition-opacity duration-500">
    <div class="flex flex-col items-center">
        <div class="mb-4 border-4 border-green-700 rounded-full animate-spin h-14 w-14 border-t-transparent"></div>
        <p class="text-lg font-semibold text-green-800">Loading...</p>
    </div>
</div>

<body class="antialiased font-semibold">
    <div class="min-h-screen bg-gray-100">
        <nav class="fixed top-0 z-50 w-full bg-[#CDEBCB] border-b border-gray-200">
            <div class="px-3 py-3 lg:px-5 lg:pl-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center justify-start rtl:justify-end">
                        <a href="{{ route('dashboard.customer') }}" class="flex ms-2 md:me-24">

                            <span
                                class="self-center text-xl font-semibold text-gray-700 sm:text-3xl whitespace-nowrap brand-font">Yalong's
                                Gown Creation</span>
                        </a>
                    </div>
                    <div class="flex items-center">
                        <div class="flex items-center ms-3">
                            <div class="flex items-center justify-end space-x-2 sm:space-x-5">
                                <div class="">
                                    <form method="GET" action="" class="relative">
                                        <input type="text" name="search" placeholder="Search..."
                                            class="bg-green-100 px-3 py-1.5 rounded-full border border-gray-300 text-sm w-40 md:w-64 focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400"
                                            value="{{ request('search') }}" />
                                        <button type="submit"
                                            class="absolute right-2 top-1.5 text-gray-500 hover:text-green-600 border-l-2">
                                            <svg class="w-4 h-4 mx-2 mt-1" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" />
                                            </svg>
                                        </button>
                                    </form>

                                </div>

                                <div>
                                    <button type="button"
                                        class="flex text-sm
                                          bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-300
                                          aria-expanded="
                                        false data-dropdown-toggle="dropdown-user">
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
                                                    class="w-full px-4 py-2 text-sm text-left text-red-600 hover:bg-gray-100"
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
        <div class="w-full pt-16 min-h-screen bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
            <div class="p-4 ">
                <div class="justify-center hidden px-4 mt-5 sm:flex">
                    <div class="w-full bg-white border rounded-md shadow-md sm:w-full">
                        <div class="px-6 py-5 text-center text-gray-700 bg-gradient-to-r rounded-2xl">
                            <h2 class="mb-1 text-xl font-bold sm:text-5xl brand-font">✨ Premium Customization
                                Available!</h2>
                            <p class="text-sm font-medium sm:text-base">
                                All products can be tailored with your preferred <span
                                    class="font-semibold underline">fabric</span> and <span
                                    class="font-semibold underline">design</span>. Build your dream outfit today!
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end mb-2 sm:hidden">
                    <button
                        onclick="document.getElementById('filterButtons').classList.toggle('hidden'); document.getElementById('filterIcon').classList.toggle('rotate-180');"
                        class="flex items-center px-4 py-2 text-sm font-semibold text-green-700 transition-all duration-300 rounded-full shadow-md bg-gradient-to-r from-green-500 to-green-700 hover:from-green-600 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        aria-expanded="false" aria-controls="filterDropdown" aria-label="Toggle filter menu">
                        <svg id="filterIcon" xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 mr-2 transition-transform duration-300" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707v3.586a1 1 0 01-.293.707l-2 2A1 1 0 0110 20v-5.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filters
                    </button>
                </div>
                <div class="relative mt-4 mb-2">
                    <div id="genderFilterButtons"
                        class="relative z-10 flex gap-3 px-2 overflow-x-auto sm:px-4 flex-nowrap sm:justify-center no-scrollbar scroll-smooth">
                        <a href="{{ route('dashboard.customer', ['category' => 'All']) }}"
                            class="px-4 py-2 text-xs sm:text-sm rounded-full transition
                {{ request('category') === 'All' && !request('gender')
                    ? 'bg-green-600 text-white shadow-md'
                    : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                            All
                        </a>
                        @foreach (['Unisex', 'Men', 'Women', 'Kids'] as $gender)
                            <a href="{{ route('dashboard.customer', ['gender' => $gender]) }}"
                                class="px-4 py-2 text-xs sm:text-sm rounded-full transition
                    {{ request('gender') === $gender
                        ? 'bg-green-600 text-white shadow-md'
                        : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                {{ $gender }}
                            </a>
                        @endforeach
                    </div>
                    <div
                        class="absolute top-0 right-0 w-8 h-full pointer-events-none bg-gradient-to-l from-white via-white/80 to-transparent">
                    </div>
                </div>

                <div class="relative mt-2 mb-4">
                    <div id="categoryFilterButtons"
                        class="relative z-10 flex gap-3 px-2 overflow-x-auto sm:px-4 flex-nowrap sm:justify-center no-scrollbar scroll-smooth">
                        @foreach (['Top', 'Bottom'] as $cat)
                            <a href="{{ route('dashboard.customer', ['clothing_type' => $cat, 'gender' => request('gender')]) }}"
                                class="px-4 py-2 text-xs sm:text-sm rounded-full transition
                {{ request('clothing_type') === $cat
                    ? 'bg-green-600 text-white shadow-md'
                    : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                    <div
                        class="absolute top-0 right-0 w-8 h-full pointer-events-none bg-gradient-to-l from-white via-white/80 to-transparent">
                    </div>
                </div>


                <div class="w-full">
                    @if ($products->isEmpty())
                        <div class="flex flex-col items-center justify-center pt-16 text-center">
                            <div class="p-4 bg-gray-100 rounded-full shadow-md">
                                <svg class="w-8 h-8 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" />
                                </svg>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-gray-700">No products found</h3>
                            <p class="mt-2 text-sm text-gray-500 max-w-md">
                                We couldn’t find any products that match your search or filters.
                                Try adjusting your filters or browse other categories.
                            </p>
                            <a href="{{ route('dashboard.customer', ['category' => 'All']) }}"
                                class="mt-6 px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg shadow hover:bg-green-700 transition">
                                Reset Filters
                            </a>
                        </div>
                    @endif
                    <div
                        class="grid grid-cols-2 sm:grid-cols-2 sm:px-4 md:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-6 mt-8 justify-center text-center sm:text-center">
                        @foreach ($products as $product)
                            <a href="{{ route('product.customer', $product->id) }}">
                                <div
                                    class="overflow-hidden transition-transform bg-white border border-gray-200 rounded-md shadow-md hover:scale-105 hover:shadow-lg">
                                    @if ($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                                            class="object-contain w-full h-32 pt-4 sm:h-48" alt="Product Image">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}"
                                            class="object-cover w-full h-48" alt="No Image">
                                    @endif

                                    <div class="p-4">
                                        <h3
                                            class="text-[10px] sm:text-sm lg:text-md font-bold text-gray-800 justify-center">
                                            {{ $product->product_name }}
                                        </h3>
                                        <p class="text-[10px] sm:text-xs text-gray-500 mb-1">
                                            Category: {{ $product->category->category_name }}
                                        </p>

                                        <p class="text-[10px] sm:text-xs text-gray-700">Fabric:
                                            {{ $product->fabric->fabric_name }}</p>
                                        <div
                                            class="grid grid-cols-4 gap-1 mt-1 sm:grid-cols-2 sm:px-4 md:grid-cols-3 lg:grid-cols-4 sm:mt-3">
                                            <span
                                                class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">S:
                                                {{ $product->size_small }}</span>
                                            <span
                                                class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">M:
                                                {{ $product->size_medium }}
                                            </span>
                                            <span
                                                class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">L:
                                                {{ $product->size_large }}
                                            </span>
                                            <span
                                                class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">XL:
                                                {{ $product->size_extra_large }}
                                            </span>
                                        </div>

                                        <div class="flex justify-start sm:px-4 sm:py-2 items-center mt-2 mb-[-16-]">
                                            <span class="text-xs font-bold text-green-700 sm:text-lg">₱
                                                {{ $product->price }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <footer class="bg-[#CDEBCB] text-white py-8">
            <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between mb-6 md:flex-row">
                    <div class="mb-4 text-center md:mb-0 md:text-left">
                        <h2 class="text-2xl font-semibold text-green-800 brand-font">Yalong's Gown Creation</h2>
                        <p class="text-sm text-green-800">Elegance worn with pride</p>

                    </div>
                    <div class="flex space-x-3">
                        <a href="https://www.facebook.com/yalongbridal" target="_blank" aria-label="Facebook"
                            class="text-green-800 transition hover:text-white">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M22 12a10 10 0 10-11.5 9.9v-7H8v-3h2.5v-2.3c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4H15c-1.2 0-1.6.8-1.6 1.6V12H17l-.5 3h-2v7A10 10 0 0022 12z" />
                            </svg>
                        </a>
                        <a href="https://instagram.com/yourpage" target="_blank" aria-label="Instagram"
                            class="text-green-800 transition hover:text-white">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 2 .3 2.5.5a5 5 0 011.8 1.2c.5.5.9 1.1 1.2 1.8.2.5.4 1.3.5 2.5.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 2-.5 2.5a5 5 0 01-1.2 1.8c-.5.5-1.1.9-1.8 1.2-.5.2-1.3.4-2.5.5-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-2-.3-2.5-.5a5 5 0 01-1.8-1.2 5 5 0 01-1.2-1.8c-.2-.5-.4-1.3-.5-2.5C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-2 .5-2.5a5 5 0 011.2-1.8 5 5 0 011.8-1.2c.5-.2 1.3-.4 2.5-.5C8.4 2.2 8.8 2.2 12 2.2m0-2.2C8.7 0 8.2 0 6.9.1 5.6.2 4.4.5 3.5.9A7.2 7.2 0 00.9 3.5c-.4.9-.7 2.1-.8 3.4C0 8.2 0 8.7 0 12s0 3.8.1 5.1c.1 1.3.4 2.5.8 3.4.4.9 1 1.7 1.7 2.4.7.7 1.5 1.3 2.4 1.7.9.4 2.1.7 3.4.8 1.3.1 1.8.1 5.1.1s3.8 0 5.1-.1c1.3-.1 2.5-.4 3.4-.8a7.2 7.2 0 002.4-1.7c.7-.7 1.3-1.5 1.7-2.4.4-.9.7-2.1.8-3.4.1-1.3.1-1.8.1-5.1s0-3.8-.1-5.1c-.1-1.3-.4-2.5-.8-3.4a7.2 7.2 0 00-1.7-2.4c-.7-.7-1.5-1.3-2.4-1.7-.9-.4-2.1-.7-3.4-.8C15.8 0 15.3 0 12 0zM12 5.8a6.2 6.2 0 016.2 6.2A6.2 6.2 0 0112 18.2 6.2 6.2 0 015.8 12 6.2 6.2 0 0112 5.8m0-2.1a8.3 8.3 0 100 16.6 8.3 8.3 0 000-16.6zM18.4 4.6a1.4 1.4 0 110 2.8 1.4 1.4 0 010-2.8z" />
                            </svg>
                        </a>
                        <a href="https://tiktok.com/@yourpage" target="_blank" aria-label="TikTok"
                            class="text-green-800 transition hover:text-white">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M12.5 2a1 1 0 011-1h3.75a.75.75 0 01.75.75v2.16a4.68 4.68 0 003.5 1.57.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 7.47 7.47 0 01-3.5-.88V17a5.5 5.5 0 11-5.5-5.5.75.75 0 01.75.75v2.5a.75.75 0 01-.75.75 2 2 0 102-2V2z" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="pt-4 mt-4 text-sm text-center text-green-800 border-t border-green-600">
                    &copy; 2025 Yalong’s Gown Creation. All rights reserved.
                </div>
            </div>
        </footer>
    </div>
    <button id="backToTopBtn"
        class="fixed z-50 invisible p-3 text-white transition-all duration-300 ease-in-out bg-green-600 rounded-full shadow-xl opacity-0 bottom-6 right-6 hover:bg-green-700 md:p-4 hover:scale-110"
        onclick="window.scrollTo({ top: 0, behavior: 'smooth' });" aria-label="Back to top" title="Back to top">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
        </svg>
    </button>
    <script>
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.classList.add('opacity-0');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        });
    </script>
    <script>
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
    </script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>

</html>
