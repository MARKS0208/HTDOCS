<x-app-layout>
    @if (Auth::user()->user_level === 'Administrator')
        <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
            <div class="p-1 border-gray-300 dark:border-gray-700 pt-16">
                <div
                    class="dark:bg-gray-800/90 backdrop-blur-md rounded-md shadow-md border-2 border-gray-300 dark:border-gray-700 p-8 relative duration-300">
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-password-form')
                    </div>
                    {{-- <div class="max-w-xl mt-5">
                    @include('profile.partials.delete-user-form')
                </div> --}}
                </div>
            </div>
        </div>
    @elseif (Auth::user()->user_level === 'Designer')
        <div class="p-4 sm:ml-64 bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
            <div class="p-1 border-gray-300 dark:border-gray-700 pt-16">
                <div
                    class="dark:bg-gray-800/90 backdrop-blur-md rounded-md shadow-md border-2 border-gray-300 dark:border-gray-700 p-8 relative duration-300">
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-password-form')
                    </div>
                    {{-- <div class="max-w-xl mt-5">
                    @include('profile.partials.delete-user-form')
                </div> --}}
                </div>
            </div>
        </div>
    @elseif (Auth::user()->user_level === 'Customer')
        <div class="w-full pt-16 min-h-screen bg-gradient-to-b from-[#e6f9e6] via-[#c2e9c2] to-[#a2d5ab]">
            <div class="p-4 dark:border-gray-700">
                <div
                    class="dark:bg-gray-800/90 backdrop-blur-md rounded-md shadow-md border-2 border-gray-300 dark:border-gray-700 p-8 relative duration-300">
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <div class="max-w-xl mt-5">
                        @include('profile.partials.update-password-form')
                    </div>
                    {{-- <div class="max-w-xl mt-5">
                    @include('profile.partials.delete-user-form')
                </div> --}}
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
