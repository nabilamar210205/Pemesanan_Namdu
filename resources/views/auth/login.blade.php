<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between mt-2">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded bg-white border-gray-300 text-[#7A0C16] focus:ring-0">
                <span class="ms-2 text-xs text-gray-600 font-medium">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-xs text-gray-600 hover:text-[#7A0C16] transition duration-200" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full py-3 bg-[#7A0C16] hover:bg-[#5C060E] text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] active:scale-95 transition duration-200 flex items-center justify-center space-x-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                <span class="text-white">Masuk ke Portal</span>
            </button>
        </div>

        <div class="text-center pt-3 border-t border-gray-100 mt-4">
            <span class="text-xs text-gray-500 font-medium block">Halaman ini khusus Staf Internal Kafe (Admin, Kasir, Kitchen, Host).</span>
            <div class="mt-2">
                <a href="{{ route('pelanggan.menu') }}" class="inline-flex items-center text-xs text-[#7A0C16] hover:underline font-bold transition duration-200">
                    &larr; Kembali ke Menu Pemesanan (Pelanggan / Guest)
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>

