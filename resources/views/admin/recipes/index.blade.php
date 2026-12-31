@extends('layouts.namdu')

@section('header_title', 'Manajemen Resep Menu (BOM / Bill of Materials)')

@section('content')
<div class="space-y-6">

    <!-- Header Description & Search Bar -->
    <div class="glass-panel p-6 rounded-2xl border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-900">Formulasi Resep Menu & Bahan Baku</h3>
            <p class="text-xs text-gray-500 mt-1">
                Atur komposisi bahan baku per 1 porsi menu. Sistem akan secara **otomatis mengoreksi dan mengurangi stok bahan baku** setiap kali pesanan masuk!
            </p>
        </div>

        <form method="GET" action="{{ route('admin.recipes.index') }}" class="flex items-center space-x-3">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama menu..."
                    class="pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7A0C16]">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            </div>
            @if($search)
                <a href="{{ route('admin.recipes.index') }}" class="text-xs text-gray-500 hover:text-[#7A0C16] underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Menus Recipe Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($menus as $menu)
            <div class="glass-panel rounded-2xl border border-gray-100 overflow-hidden hover:shadow-lg transition flex flex-col">
                <div class="p-5 flex items-start space-x-4">
                    <!-- Image -->
                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0 border border-gray-200">
                        @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-grow min-w-0">
                        <span class="inline-block px-2.5 py-0.5 rounded-md text-xs font-semibold bg-gray-100 text-gray-600 mb-1">
                            {{ $menu->category ? $menu->category->nama_kategori : 'Tanpa Kategori' }}
                        </span>
                        <h4 class="font-bold text-gray-900 text-base truncate">{{ $menu->nama_menu }}</h4>
                        <p class="text-sm font-semibold text-[#7A0C16] mt-0.5">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Recipe Content Summary -->
                <div class="px-5 py-3 bg-gray-50/60 border-t border-b border-gray-100 space-y-2 text-xs text-gray-600 flex-grow">
                    <div class="flex items-center justify-between">
                        <span>Status Resep:</span>
                        @if($menu->recipeItems->count() > 0)
                            <span class="font-bold text-emerald-600 flex items-center space-x-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                <span>{{ $menu->recipeItems->count() }} Bahan Baku</span>
                            </span>
                        @else
                            <span class="font-bold text-amber-600">⚠ Belum Diatur</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <span>HPP Bahan & Margin:</span>
                        <div class="text-right">
                            <span class="font-bold text-gray-900 block">
                                Rp {{ number_format($menu->profit_margin['hpp'], 0, ',', '.') }}
                            </span>
                            <span class="px-1.5 py-0.2 rounded text-[10px] font-extrabold border {{ $menu->profit_margin['badge_color'] }}">
                                {{ $menu->profit_margin['margin_percent'] }}% Margin
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <span>Max Porsi (Dari Stok Bahan):</span>
                        <span class="font-bold text-gray-900 text-sm">
                            {{ $menu->max_portions }} Porsi
                        </span>
                    </div>

                    <!-- Ingredients badges snippet -->
                    @if($menu->recipeItems->count() > 0)
                        <div class="pt-1 flex flex-wrap gap-1">
                            @foreach($menu->recipeItems->take(4) as $item)
                                @if($item->ingredient)
                                    <span class="px-2 py-0.5 rounded bg-white border border-gray-200 text-[10px] font-medium text-gray-600">
                                        {{ $item->ingredient->nama_bahan }}: {{ (float)$item->jumlah_dibutuhkan }}{{ $item->ingredient->satuan }}
                                    </span>
                                @endif
                            @endforeach
                            @if($menu->recipeItems->count() > 4)
                                <span class="px-1.5 py-0.5 text-[10px] text-gray-400">+{{ $menu->recipeItems->count() - 4 }} lagi</span>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Footer Action Button -->
                <div class="p-4 bg-white border-t border-gray-100">
                    <a href="{{ route('admin.recipes.show', $menu->id) }}"
                       class="btn-maroon w-full py-2.5 px-4 rounded-xl bg-[#7A0C16] hover:bg-[#5E0911] text-xs font-semibold shadow-sm transition flex items-center justify-center space-x-2"
                       style="color: #ffffff !important;">
                        <svg class="w-4 h-4 text-white" style="color: #ffffff !important;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        <span style="color: #ffffff !important;">Kelola Composition / Resep</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-gray-400 glass-panel rounded-2xl">
                Tidak ada menu ditemukan.
            </div>
        @endforelse
    </div>

</div>
@endsection
