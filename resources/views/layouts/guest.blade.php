<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://unpkg.com/flowbite@1.7.0/dist/flowbite.js"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;600&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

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

<body
    class="body-font text-gray-800 bg-gradient-to-b from-[#fdf2f8] to-[#fbcfe8] min-h-screen flex items-center justify-center">
    <!-- Loading Overlay -->
    <div id="loader"
        class="fixed inset-0 bg-white z-[9999] flex items-center justify-center transition-opacity duration-500">
        <div class="flex flex-col items-center">
            <div class="animate-spin rounded-full h-14 w-14 border-4 border-green-700 border-t-transparent mb-4"></div>
            <p class="text-green-800 font-semibold text-lg">Crafting Elegance...</p>
        </div>
    </div>

    @extends('pages.alerts.sweetalert')
    <div class="max-w-md w-full bg-white rounded-xl shadow-2xl p-8 mx-4 animate-fade-in">
        <h2 class="text-4xl brand-font text-green-800 text-center mb-6">Yalong’s Gown Creation</h2>
        <p class="text-center text-gray-600 mb-8">Sign in to your account</p>
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Loader
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.classList.add('opacity-0');
            setTimeout(() => loader.style.display = 'none', 500);
        });
    </script>
</body>

</html>
