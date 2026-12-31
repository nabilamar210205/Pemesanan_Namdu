<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Namdu Coffee - Pemesanan Restoran</title>
    <link rel="icon" type="image/png" href="{{ asset('logo_namdu.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    <style>
        .scrollbar-none::-webkit-scrollbar { display: none; }
        .scrollbar-none { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="h-full bg-[#FAF8F8] text-[#2D2525] flex flex-col">

    <!-- ===== TOP HEADER ===== -->
    <header class="bg-[#7A0C16] text-white sticky top-0 z-30 shadow-md">
        <div class="w-full max-w-[1720px] mx-auto px-4 sm:px-6 lg:px-10 xl:px-12 py-3.5 flex items-center justify-between gap-4">

            {{-- Logo --}}
            <a href="{{ route('pelanggan.menu') }}" class="flex items-center gap-2.5 sm:gap-3 flex-shrink-0">
                <img src="{{ asset('logo_namdu.png') }}" alt="Logo Namdu"
                     class="w-10 h-10 sm:w-12 sm:h-12 object-contain bg-white rounded-full p-0.5 shadow-sm flex-shrink-0">
                <div class="flex-shrink-0">
                    <h1 class="font-extrabold text-xs sm:text-base tracking-widest text-white leading-none">NAMDU COFFEE</h1>
                    <span class="text-[9px] sm:text-[10px] text-red-200 font-medium tracking-wider">TABLE SERVICE ORDERING</span>
                </div>
            </a>

            {{-- Desktop Nav Links (lg+) --}}
            <nav class="hidden lg:flex items-center gap-8 xl:gap-10">
                <a href="{{ route('pelanggan.menu') }}"
                   class="text-sm xl:text-base font-semibold whitespace-nowrap transition py-1
                          {{ request()->routeIs('pelanggan.menu') ? 'text-white border-b-2 border-white pb-0.5' : 'text-red-200 hover:text-white' }}">
                    Menu Pemesanan
                </a>
                <a href="{{ route('pelanggan.order.history') }}"
                   class="text-sm xl:text-base font-semibold whitespace-nowrap transition py-1
                          {{ request()->routeIs('pelanggan.order.history') ? 'text-white border-b-2 border-white pb-0.5' : 'text-red-200 hover:text-white' }}">
                    Status / Riwayat
                </a>
            </nav>

            {{-- Right Side: Meja badge + Staff Portal --}}
            <div class="flex items-center gap-3 sm:gap-4 flex-shrink-0">

                {{-- Meja Indicator --}}
                @if(session('table_id'))
                    <span class="flex items-center gap-2 px-3 sm:px-4 py-1.5 sm:py-2 bg-white/10 border border-white/20
                                 text-white text-xs sm:text-sm font-bold rounded-xl shadow-inner whitespace-nowrap">
                        <span>Meja: <strong class="text-white">{{ \App\Models\Table::find(session('table_id'))->nomor_meja ?? '?' }}</strong></span>
                    </span>
                @endif

                {{-- Staff Portal Button - Desktop only --}}
                <div class="hidden lg:flex flex-col items-end">
                    @if(auth()->check())
                        <a href="{{ route('dashboard') }}"
                           class="text-xs sm:text-sm font-semibold text-red-200 hover:text-white transition whitespace-nowrap leading-tight">
                            Portal Staff
                            <span class="text-[10px] text-red-300">({{ auth()->user()->role }})</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-[11px] font-medium text-red-300/80 hover:text-white transition">
                                Keluar Staff
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-xs sm:text-sm font-semibold text-red-200 hover:text-white transition whitespace-nowrap leading-tight">
                            Staff Portal
                        </a>
                        <span class="text-[10px] text-red-300/60 font-medium whitespace-nowrap">
                            Selain karyawan dilarang mencoba login
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="flex-grow overflow-y-auto w-full">
        <div class="w-full max-w-[1720px] mx-auto px-4 sm:px-6 lg:px-10 xl:px-12 py-5 sm:py-6 lg:py-8 pb-24 lg:pb-12">

            @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-green-500/10 border border-green-500/30 text-green-700 text-xs flex items-center gap-2"
                     x-data="{ show: true }" x-show="show">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="flex-grow font-semibold">{{ session('success') }}</span>
                    <button @click="show = false" class="font-bold flex-shrink-0">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-700 text-xs flex items-center gap-2"
                     x-data="{ show: true }" x-show="show">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span class="flex-grow font-semibold">{{ session('error') }}</span>
                    <button @click="show = false" class="font-bold flex-shrink-0">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- ===== BOTTOM NAV (Mobile & Tablet only — hidden on lg+) ===== -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-gray-200
                py-1.5 px-2 flex items-center justify-around z-20 shadow-[0_-4px_12px_rgba(0,0,0,0.06)]">

        <a href="{{ route('pelanggan.menu') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition
                  {{ request()->routeIs('pelanggan.menu') ? 'text-[#7A0C16] bg-red-50' : 'text-gray-400 hover:text-[#7A0C16]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="text-[10px] font-semibold">Menu</span>
        </a>

        <a href="{{ route('pelanggan.order.history') }}"
           class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition
                  {{ request()->routeIs('pelanggan.order.history') ? 'text-[#7A0C16] bg-red-50' : 'text-gray-400 hover:text-[#7A0C16]' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            <span class="text-[10px] font-semibold">Riwayat</span>
        </a>

        @if(auth()->check())
            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition text-gray-400 hover:text-[#7A0C16]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-[10px] font-semibold">Staff</span>
            </a>
        @else
            <a href="{{ route('login') }}"
               class="flex flex-col items-center gap-0.5 px-3 py-1 rounded-xl transition text-gray-400 hover:text-[#7A0C16]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span class="text-[10px] font-semibold">Staff</span>
            </a>
        @endif
    </nav>

    @yield('scripts')
</body>
</html>
