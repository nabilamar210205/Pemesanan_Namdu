<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" 
                    class="w-full py-3 bg-[#7A0C16] hover:bg-[#5C060E] text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] active:scale-95 transition duration-200 flex items-center justify-center space-x-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                <span class="text-white">Daftar Akun Baru</span>
            </button>
        </div>

        <div class="text-center pt-2">
            <span class="text-xs text-gray-600">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="text-xs text-[#7A0C16] hover:underline font-bold transition duration-200 ml-1">
                Masuk Portal
            </a>
        </div>
    </form>
</x-guest-layout>
