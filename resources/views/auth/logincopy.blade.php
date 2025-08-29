<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Yalong's Gown Creation</title>
    <!-- Flowbite CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet" />
    <!-- Tailwind CSS -->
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
<body class="body-font text-gray-800 bg-gradient-to-b from-[#fdf2f8] to-[#fbcfe8] min-h-screen flex items-center justify-center">
    <!-- Loading Overlay -->
    <div id="loader" class="fixed inset-0 bg-white z-[9999] flex items-center justify-center transition-opacity duration-500">
        <div class="flex flex-col items-center">
            <div class="animate-spin rounded-full h-14 w-14 border-4 border-green-700 border-t-transparent mb-4"></div>
            <p class="text-green-800 font-semibold text-lg">Crafting Elegance...</p>
        </div>
    </div>

    <!-- Login Form -->
    <div class="max-w-md w-full bg-white rounded-xl shadow-2xl p-8 mx-4 animate-fade-in">
        <h2 class="text-4xl brand-font text-green-800 text-center mb-6">Yalong’s Gown Creation</h2>
        <p class="text-center text-gray-600 mb-8">Sign in to your account</p>
        <form class="space-y-6" method="POST">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                <input type="email" id="email" name="email" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                       placeholder="you@example.com" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400"
                       placeholder="••••••••" />
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember"
                           class="h-4 w-4 text-green-600 focus:ring-green-400 border-gray-300 rounded" />
                    <label for="remember" class="ml-2 text-sm text-gray-600">Remember Me</label>
                </div>
                <a href="#" class="text-sm text-green-700 hover:text-green-800">Forgot Password?</a>
            </div>
            <button type="submit"
                    class="w-full bg-green-700 text-white px-6 py-2 rounded-full hover:bg-green-800 transition font-semibold">
                Sign In
            </button>
        </form>
        <p class="text-center text-sm text-gray-600 mt-6">
            Don’t have an account? <a href="{{ route('register') }}" class="text-green-700 hover:text-green-800 font-medium">Register here</a>
        </p>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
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
