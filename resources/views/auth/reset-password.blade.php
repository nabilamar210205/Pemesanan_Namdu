<x-guest-layout>
    <div class="mb-4 text-xs text-gray-600 leading-relaxed">
        Silakan masukkan kata sandi baru untuk akun staf Anda.
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full py-3 bg-[#7A0C16] hover:bg-[#5C060E] text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] active:scale-95 transition duration-200">
                Simpan Kata Sandi Baru
            </button>
        </div>

        <div class="text-center pt-3 border-t border-gray-100">
            <a href="{{ route('login') }}" class="inline-flex items-center text-xs text-[#7A0C16] hover:underline font-bold transition duration-200">
                &larr; Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
