<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-[#fffaf5] to-[#ffe3ec] py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-center text-pink-700 mb-8">Custom Gown Creation Form</h2>
            <form action="" method="POST" class="space-y-6">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full Name</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" required class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500">
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Body Measurements (in cm)</h3>
                    <div class="grid sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm">Height</label>
                            <input type="number" name="height" required class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Bust</label>
                            <input type="number" name="bust" required class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Waist</label>
                            <input type="number" name="waist" required class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Hips</label>
                            <input type="number" name="hips" required class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Shoulder Width</label>
                            <input type="number" name="shoulder" required class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Arm Length</label>
                            <input type="number" name="arm_length" class="form-input w-full">
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Gown Preferences</h3>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm">Type of Gown</label>
                            <select name="gown_type" required class="form-select w-full">
                                <option value="">Select Type</option>
                                <option>Ball Gown</option>
                                <option>Mermaid</option>
                                <option>A-Line</option>
                                <option>Sheath</option>
                                <option>Empire</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Preferred Color</label>
                            <input type="text" name="color" class="form-input w-full">
                        </div>
                        <div>
                            <label class="block text-sm">Occasion</label>
                            <select name="occasion" class="form-select w-full">
                                <option value="">Select Occasion</option>
                                <option>Wedding</option>
                                <option>Debut</option>
                                <option>Pageant</option>
                                <option>Formal Event</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Budget Range (₱)</label>
                            <input type="text" name="budget" class="form-input w-full">
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Special Requests / Notes</label>
                    <textarea name="notes" rows="4" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:ring-pink-500 focus:border-pink-500"></textarea>
                </div>
                <div class="text-center">
                    <button type="submit"
                        class="bg-pink-600 text-white font-medium px-6 py-2 rounded-full shadow hover:bg-pink-700 transition">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
