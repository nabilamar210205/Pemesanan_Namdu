<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Namdu Coffee - Management System</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('logo_namdu.png') }}">
    <!-- Tailwind & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Select2 Searchable Dropdown -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--single {
            height: 40px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.75rem !important;
            background-color: #ffffff !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 10px !important;
            font-size: 0.75rem !important;
            color: #111827 !important;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single {
            border-color: #7A0C16 !important;
            outline: none !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #111827 !important;
            line-height: normal !important;
            padding-left: 0 !important;
            padding-right: 20px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
            right: 8px !important;
        }
        .select2-dropdown {
            border: 1px solid #e5e7eb !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.12) !important;
            overflow: hidden !important;
            z-index: 9999 !important;
        }
        .select2-search--dropdown { padding: 8px !important; }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border: 1px solid #d1d5db !important;
            border-radius: 0.5rem !important;
            padding: 6px 10px !important;
            font-size: 0.75rem !important;
            outline: none !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field:focus {
            border-color: #7A0C16 !important;
        }
        .select2-results__option {
            font-size: 0.75rem !important;
            padding: 8px 12px !important;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: #7A0C16 !important;
            color: #ffffff !important;
        }
    </style>
</head>
<body class="h-full bg-gray-50 text-gray-800 flex flex-col md:flex-row overflow-hidden">
    
    <!-- Sidebar Navigation -->
    <aside class="w-full md:w-64 glass-panel flex flex-col flex-shrink-0 z-30" x-data="{ mobileMenuOpen: false }">
        <!-- Top bar for Mobile -->
        <div class="flex items-center justify-between p-4 border-b border-white/5 md:border-none">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('logo_namdu.png') }}" alt="Logo Namdu" class="w-16 h-16 object-contain bg-white/5 p-0.5 rounded-lg border border-white/10">
                <div>
                    <h1 class="font-bold text-lg tracking-wider text-[#7A0C16]">NAMDU</h1>
                    <p class="text-xs text-gray-400 font-medium">Coffee & Eatery</p>
                </div>
            </div>
            <!-- Mobile Menu Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-400 hover:text-white focus:outline-none">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Links (Collapsible on mobile) -->
        <div class="flex-grow md:flex md:flex-col justify-between p-4 overflow-y-auto" :class="mobileMenuOpen ? 'block' : 'hidden md:block'">
            <nav class="space-y-2">
                @if(auth()->user()->role === 'admin')
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2">Admin Dashboard</div>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2" /></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        <span>Kelola User</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        <span>Kelola Kategori</span>
                    </a>
                    <a href="{{ route('admin.menus.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.menus.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        <span>Kelola Menu</span>
                    </a>
                    <a href="{{ route('admin.ingredients.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.ingredients.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        <span>Stok Bahan Baku</span>
                    </a>
                    <a href="{{ route('admin.recipes.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.recipes.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        <span>Resep Menu (BOM)</span>
                    </a>
                    <a href="{{ route('admin.tables.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.tables.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span>Kelola Meja</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                        <span>Kelola Pesanan</span>
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span>Laporan Penjualan</span>
                    </a>
                @elseif(auth()->user()->role === 'kasir')
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2">Kasir Dashboard</div>
                    <a href="{{ route('kasir.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.dashboard') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2" /></svg>
                        <span>Dashboard Pesanan</span>
                    </a>
                    <a href="{{ route('kasir.pos') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.pos') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2h2a2 2 0 002-2z" /></svg>
                        <span>POS Pemesanan</span>
                    </a>
                    <a href="{{ route('kasir.transactions') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.transactions') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M10 6h4" /></svg>
                        <span>Riwayat Transaksi</span>
                    </a>
                    <a href="{{ route('kasir.printer-settings') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kasir.printer-settings*') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        <span>Pengaturan Printer</span>
                    </a>
                @elseif(auth()->user()->role === 'kitchen')
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2">Kitchen (Makanan)</div>
                    <a href="{{ route('kitchen.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('kitchen.dashboard') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 11-2 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                        <span>Dashboard Dapur</span>
                    </a>
                @elseif(auth()->user()->role === 'bar')
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2">Bar (Minuman)</div>
                    <a href="{{ route('bar.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('bar.dashboard') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <span>Dashboard Bar</span>
                    </a>
                @elseif(auth()->user()->role === 'host')
                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-3 mb-2">Host Dashboard</div>
                    <a href="{{ route('host.dashboard') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('host.dashboard') ? 'amber-gradient text-white font-semibold' : 'text-gray-700 hover:bg-gray-100 hover:text-[#7A0C16]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span>Dashboard Meja</span>
                    </a>
                @endif
            </nav>

            <!-- Bottom User Account details -->
            <div class="mt-8 border-t border-gray-200 pt-4">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-full bg-[#7A0C16]/10 flex items-center justify-center text-[#7A0C16] font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="overflow-hidden">
                            <h2 class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</h2>
                            <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                </div>
                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-red-600 hover:text-red-700 rounded-xl hover:bg-red-50 transition text-sm font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Header Panel -->
        <header class="glass-panel py-4 px-6 flex items-center justify-between z-10">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-wide">
                    @yield('header_title', 'Management Panel')
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Namdu Coffee real-time workflow</p>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Clock indicator -->
                <div class="text-sm text-gray-600 hidden md:block" x-data="{ time: '' }" x-init="setInterval(() => { time = new Date().toLocaleTimeString('id-ID') }, 1000)">
                    Waktu Server: <span class="text-[#7A0C16] font-semibold" x-text="time || new Date().toLocaleTimeString('id-ID')"></span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <div class="flex-grow p-6 overflow-y-auto">
            <!-- Alert Banner -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-sm flex items-center space-x-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="flex-grow font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-600 hover:text-green-900 font-bold">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm flex items-center space-x-3 shadow-sm" x-data="{ show: true }" x-show="show">
                    <svg class="w-5 h-5 flex-shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <span class="flex-grow font-medium">{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-600 hover:text-red-900 font-bold">&times;</button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        window.initSelect2 = function (root = document) {
            if (!window.jQuery || !jQuery.fn.select2) return;
            jQuery(root).find('select:not([data-no-select2])').each(function () {
                const el = this;
                const $el = jQuery(el);
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.trigger('change.select2');
                    return;
                }
                const modalParent = el.closest('.fixed');
                $el.select2({
                    width: '100%',
                    dropdownParent: modalParent ? jQuery(modalParent) : jQuery(document.body),
                    language: {
                        noResults: function () { return 'Data tidak ditemukan'; }
                    }
                }).on('select2:select select2:clear', function () {
                    el.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });
        };

        document.addEventListener('DOMContentLoaded', function () {
            window.initSelect2();
            // Sync Select2 whenever an edit modal opens or select options update
            const observer = new MutationObserver(function () {
                jQuery('select.select2-hidden-accessible').each(function () {
                    const $el = jQuery(this);
                    if ($el.val() !== this.value) {
                        $el.val(this.value).trigger('change.select2');
                    }
                });
            });
            observer.observe(document.body, { attributes: true, subtree: true, attributeFilter: ['style', 'class'] });
        });
    </script>
    @yield('scripts')
</body>
</html>
