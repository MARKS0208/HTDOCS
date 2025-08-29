<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form  class="space-y-6" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />
            <x-text-input id="email" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-green-400 focus:border-green-400" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div class="flex items-center justify-between mt-3">
            <div class="flex items-center">
                <input type="checkbox" id="remember_me" name="remember"
                    class="h-4 w-4 text-green-600 focus:ring-green-400 border-gray-300 rounded" />
                <label for="remember" class="ml-2 text-sm text-gray-600">Remember Me</label>
            </div>
            <a href="{{ route('password.request') }}" class="text-sm text-green-700 hover:text-green-800">Forgot Password?</a>
        </div>
        <button type="submit"
            class="w-full bg-green-700 text-white px-6 py-2 mt-3 rounded-full hover:bg-green-800 transition font-semibold">
            Sign In
        </button>
    </form>
    <p class="text-center text-sm text-gray-600 mt-6">
        Don’t have an account? <a href="{{ route('register') }}"
            class="text-green-700 hover:text-green-800 font-medium">Register here</a>
    </p>

    <!-- Remember Me -->
    {{-- <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center text-end">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 ">
                {{ __('Log in') }}
            </x-primary-button>
        </div> --}}
    </form>
</x-guest-layout>
