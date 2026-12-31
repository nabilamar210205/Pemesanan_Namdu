<x-guest-layout>
    <div class="mb-4 text-xs text-gray-600 leading-relaxed">
        Lupa kata sandi akun staf Anda? Masukkan alamat email yang terdaftar, lalu sistem akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Alamat Email Staf</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="contoh: kasir@namdu.com"
                   class="w-full bg-white border border-gray-300 rounded-xl py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0 mt-1 shadow-sm">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full py-3 bg-[#7A0C16] hover:bg-[#5C060E] text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] active:scale-95 transition duration-200">
                Kirim Tautan Reset Kata Sandi
            </button>
        </div>

        <div class="text-center pt-3 border-t border-gray-100">
            <a href="{{ route('login') }}" class="inline-flex items-center text-xs text-[#7A0C16] hover:underline font-bold transition duration-200">
                &larr; Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
