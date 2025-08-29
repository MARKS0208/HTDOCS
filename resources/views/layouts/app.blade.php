<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'YGC') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils@0.3/camera_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/control_utils@0.6/control_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils@0.3/drawing_utils.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/pose@0.5/pose.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.tailwindcss.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .brand-font {
            font-family: "Great Vibes", cursive;
        }

        .body-font {
            font-family: "Poppins", sans-serif;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        html {
            scroll-padding-top: 80px;
            scroll-behavior: smooth;
        }

        div.dataTables_wrapper {
            margin-bottom: 20px;
            /* Optional spacing below DataTable */
        }

        div.dataTables_filter {
            margin-bottom: 15px;
            /* Adds space between search and table */
        }

        .dataTables_length select {
            font-size: 14px;
            padding: 3px 15px;
            width: 65px;
        }

        .dataTables_filter input {
            font-size: 14px;
            padding: 5px 10px;
            width: 200px;
        }

        /* Optional spacing fix */
        div.dataTables_filter {
            margin-bottom: 15px;
        }
    </style>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <div id="loader"
            class="fixed inset-0 bg-white z-[9999] flex items-center justify-center transition-opacity duration-500">
            <div class="flex flex-col items-center">
                <!-- Spinner -->
                <div class="animate-spin rounded-full h-14 w-14 border-4 border-green-700 border-t-transparent mb-4">
                </div>
                <p class="text-green-800 font-semibold text-lg">Loading...</p>
            </div>
        </div>
        @if (auth()->user()->user_level === 'Administrator')
            @include('layouts.navigation')
        @elseif (auth()->user()->user_level === 'Designer')
            @include('layouts.navigation-designer')
        @elseif (auth()->user()->user_level === 'Customer')
            @include('layouts.navigation-customer')
        @endif
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset
        @extends('pages.alerts.sweetalert')
        <main>
            {{ $slot }}
        </main>
    </div>
    <script>
        // Fade out loader after page fully loads
        window.addEventListener('load', () => {
            const loader = document.getElementById('loader');
            loader.classList.add('opacity-0');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500); // matches the transition duration
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
