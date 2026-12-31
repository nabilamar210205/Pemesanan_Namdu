@extends('layouts.pelanggan')

@section('content')
<div x-data="cartApp()" x-init="initCart()" class="relative">

    <!-- Responsive Main Grid: full on mobile, 8 cols + 4 cols on desktop -->
    <div class="lg:grid lg:grid-cols-12 lg:gap-8 xl:gap-10 items-start">
        
        <!-- Left Side: Categories and Menu Items -->
        <div class="lg:col-span-8 xl:col-span-8 2xl:col-span-8 space-y-6 sm:space-y-7">
            
            <!-- Category Scroller -->
            <div class="flex space-x-2.5 overflow-x-auto pb-3 scrollbar-none">
                <a href="{{ route('pelanggan.menu') }}" 
                   class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold whitespace-nowrap transition duration-200 {{ !$selected_category ? 'bg-[#7A0C16] text-white shadow-sm shadow-red-900/10' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('pelanggan.menu', ['category_id' => $category->id]) }}" 
                       class="px-6 py-2.5 rounded-full text-xs sm:text-sm font-bold whitespace-nowrap transition duration-200 {{ $selected_category == $category->id ? 'bg-[#7A0C16] text-white shadow-sm shadow-red-900/10' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                        {{ $category->nama_kategori }}
                    </a>
                @endforeach
            </div>

            <!-- Menus Grid: 1 col mobile → 2 col sm/md/lg/xl → 3 col 2xl -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-2 2xl:grid-cols-3 gap-5 sm:gap-6">
                @forelse($menus as $menu)
                    <div class="bg-white border border-gray-200/90 rounded-2xl p-4 sm:p-5 flex space-x-4 shadow-sm hover:shadow-md hover:border-red-200 transition duration-300 min-h-[136px]">
                        <!-- Image -->
                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden bg-gray-50 flex-shrink-0 relative border border-gray-100 shadow-inner">
                            @if($menu->gambar)
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                </div>
                            @endif
                            @if($menu->stok <= 0 || $menu->status === 'habis')
                                <span class="absolute bottom-1.5 left-1.5 bg-rose-700/95 text-white text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded shadow-sm">
                                    Habis
                                </span>
                            @elseif($menu->stok <= 5 || $menu->status === 'menipis')
                                <span class="absolute bottom-1.5 left-1.5 bg-amber-600/95 text-white text-[9px] sm:text-[10px] font-bold px-2 py-0.5 rounded shadow-sm">
                                    Sisa {{ $menu->stok }} Porsi
                                </span>
                            @endif
                        </div>

                        <!-- Product details -->
                        <div class="flex-grow flex flex-col justify-between min-w-0">
                            <div>
                                <h3 class="font-bold text-gray-900 text-sm sm:text-base leading-snug line-clamp-2" title="{{ $menu->nama_menu }}">{{ $menu->nama_menu }}</h3>
                                <p class="text-xs text-gray-500 mt-1.5 line-clamp-2 leading-relaxed font-light">{{ $menu->deskripsi }}</p>
                            </div>
                            <div class="flex items-center justify-between gap-2 flex-wrap mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-sm sm:text-base font-extrabold text-[#7A0C16] whitespace-nowrap">Rp {{ number_format($menu->harga, 0, ',', '.') }}</span>
                                
                                <!-- Add Button / Qty Selector -->
                                <div class="flex items-center flex-shrink-0">
                                    @if($menu->stok <= 0 || $menu->status === 'habis')
                                        <button type="button" disabled class="px-3.5 py-1.5 text-xs font-bold rounded-lg bg-gray-100 text-gray-400 border border-gray-200 cursor-not-allowed whitespace-nowrap">
                                            Habis
                                        </button>
                                    @else
                                        <template x-if="getItemQty({{ $menu->id }}) > 0">
                                            <div class="flex items-center space-x-1.5 bg-gray-100 border border-gray-200 rounded-xl p-1">
                                                <button @click="decrementItem({{ $menu->id }})" class="w-7 h-7 text-xs text-gray-700 hover:text-gray-900 rounded-lg bg-white shadow-sm border border-gray-200 flex items-center justify-center font-bold">-</button>
                                                <span class="text-xs sm:text-sm text-gray-900 font-bold px-1.5" x-text="getItemQty({{ $menu->id }})"></span>
                                                <button @click="incrementItem({{ $menu->id }}, {{ $menu->stok }})" class="w-7 h-7 text-xs text-gray-700 hover:text-gray-900 rounded-lg bg-white shadow-sm border border-gray-200 flex items-center justify-center font-bold">+</button>
                                            </div>
                                        </template>
                                        <template x-if="getItemQty({{ $menu->id }}) === 0">
                                            <button @click="addToCart({ id: {{ $menu->id }}, name: '{{ $menu->nama_menu }}', price: {{ $menu->harga }}, max: {{ $menu->stok }} })" 
                                                    class="px-4 py-1.5 text-xs sm:text-sm font-bold rounded-xl bg-[#7A0C16] text-white hover:bg-[#5C060E] hover:scale-105 active:scale-95 transition shadow-sm whitespace-nowrap">
                                                Tambah
                                            </button>
                                        </template>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white border border-gray-200 rounded-2xl col-span-full shadow-sm">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p class="text-sm text-gray-500">Tidak ada menu yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Side: Persistent Sidebar Cart (Desktop Only) -->
        <div class="hidden lg:block lg:col-span-4 xl:col-span-4 2xl:col-span-4 lg:sticky lg:top-24 bg-white border border-gray-200 rounded-3xl p-6 xl:p-7 shadow-sm">
            <div class="flex items-center space-x-2.5 pb-4 border-b border-gray-150 mb-5">
                <svg class="w-6 h-6 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                <h2 class="text-base sm:text-lg font-bold text-gray-900">Keranjang Pesanan</h2>
            </div>

            <!-- Empty state check -->
            <div x-show="totalCount === 0" class="text-center py-14 text-gray-400 text-xs sm:text-sm">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span class="font-medium text-gray-500">Keranjang masih kosong.</span>
                <p class="text-[11px] text-gray-400 mt-1">Pilih menu lezat di samping untuk memesan.</p>
            </div>

            <div x-show="totalCount > 0" class="space-y-6">
                <!-- Items List -->
                <div class="space-y-3 max-h-[38vh] overflow-y-auto pr-1 scrollbar-none">
                    <template x-for="item in cart" :key="item.id">
                        <div class="p-3 bg-gray-50/80 rounded-2xl border border-gray-150/70 hover:bg-gray-50 transition space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="min-w-0 pr-3">
                                    <h4 class="text-xs sm:text-sm font-bold text-gray-900 truncate" x-text="item.name"></h4>
                                    <span class="text-xs text-[#7A0C16] font-extrabold" x-text="'Rp ' + formatRupiah(item.price)"></span>
                                </div>
                                <div class="flex items-center space-x-2 flex-shrink-0">
                                    <button type="button" @click="decrementItem(item.id)" class="w-6 h-6 sm:w-7 sm:h-7 text-xs text-gray-700 bg-white hover:bg-gray-100 border border-gray-250 rounded-lg flex items-center justify-center font-bold shadow-xs transition">-</button>
                                    <span class="text-xs sm:text-sm text-gray-900 font-bold w-5 text-center" x-text="item.qty"></span>
                                    <button type="button" @click="incrementItem(item.id, item.max)" class="w-6 h-6 sm:w-7 sm:h-7 text-xs text-gray-700 bg-white hover:bg-gray-100 border border-gray-250 rounded-lg flex items-center justify-center font-bold shadow-xs transition">+</button>
                                </div>
                            </div>
                            <input type="text" x-model="item.note" @input="saveCart()" maxlength="255"
                                   placeholder="Catatan menu ini (opsional, misal: es sedikit)..."
                                   class="w-full bg-white border border-gray-200 rounded-lg py-1.5 px-2.5 text-[11px] text-gray-800 placeholder-gray-400 focus:border-[#7A0C16] focus:ring-0">
                        </div>
                    </template>
                </div>

                <!-- Checkout Form Desktop -->
                <form action="{{ route('pelanggan.checkout') }}" method="POST" class="space-y-4" id="checkout-form-desktop" @submit.prevent="handleCheckoutSubmit($event)">
                    @csrf
                    <input type="hidden" name="cart_items" :value="JSON.stringify(cart)">
                    
                    <!-- Table Status Banner -->
                    <div class="p-4 rounded-2xl border {{ session('table_id') ? 'bg-green-50 border-green-200 text-green-800' : 'bg-amber-50 border-amber-200 text-amber-800' }} text-xs">
                        @if(session('table_id'))
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="font-semibold">Meja Terpilih: <strong class="text-[#7A0C16] text-sm sm:text-base font-extrabold">{{ $table ? $table->nomor_meja : 'Meja' }}</strong></span>
                                </div>
                                <a href="{{ route('pelanggan.table.clear') }}" class="text-red-600 hover:underline text-xs font-bold">Ganti Meja</a>
                            </div>
                        @else
                            <div @click="openQrScannerModal()" class="space-y-1.5 cursor-pointer hover:bg-amber-100/60 p-1.5 rounded-xl transition">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold flex items-center space-x-1.5 text-amber-900 text-xs sm:text-sm">
                                        <svg class="w-4 h-4 text-amber-600 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                        <span>Belum Scan QR Meja</span>
                                    </span>
                                    <span class="text-xs font-bold text-[#7A0C16] underline">Buka Scanner &rarr;</span>
                                </div>
                                <p class="text-[11px] text-amber-800 font-light leading-relaxed">Silakan scan QR Code yang tertera pada meja Anda untuk memesan menu.</p>
                            </div>
                        @endif
                    </div>

                    @if(session('table_id'))
                        <!-- Nama Pemesan -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Atas Nama Pemesan</label>
                            <input type="text" name="nama_pemesan" required 
                                   placeholder="Masukkan nama Anda (misal: Budi)..." 
                                   class="w-full bg-white border border-gray-300 rounded-xl py-3 px-3.5 text-xs sm:text-sm text-gray-800 focus:border-[#7A0C16] focus:ring-0 shadow-xs">
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wider mb-1.5">Metode Pembayaran</label>
                            <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs sm:text-sm font-semibold text-gray-800 flex items-center justify-between shadow-xs">
                                <div class="flex items-center space-x-2.5">
                                    <svg class="w-4 h-4 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    <span>Bayar Langsung di Kasir</span>
                                </div>
                                <span class="px-2.5 py-1 bg-[#7A0C16]/10 text-[#7A0C16] text-[10px] sm:text-xs font-bold rounded-md">Kasir</span>
                            </div>
                            <input type="hidden" name="metode_bayar" value="kasir">
                        </div>
                    @endif

                    <!-- Calculations -->
                    <div class="pt-3.5 border-t border-gray-200 text-xs sm:text-sm space-y-2 text-gray-600">
                        <div class="flex justify-between items-center">
                            <span class="font-medium">Total Items</span>
                            <span class="font-bold text-gray-800" x-text="totalCount + ' porsi'"></span>
                        </div>
                        <div class="flex justify-between items-center font-bold text-gray-900 text-sm pt-2.5 border-t border-dashed border-gray-200">
                            <span class="text-base font-extrabold">Grand Total</span>
                            <span class="text-[#7A0C16] text-lg sm:text-2xl font-black" x-text="'Rp ' + formatRupiah(totalPrice)"></span>
                        </div>
                    </div>

                    <!-- Submit -->
                    @if(session('table_id'))
                        <button type="submit" :disabled="isSubmitting"
                                :class="isSubmitting ? 'opacity-60 cursor-not-allowed' : 'hover:bg-[#5C060E] hover:scale-[1.01] active:scale-95'"
                                class="w-full py-4 rounded-xl text-xs sm:text-sm font-bold bg-[#7A0C16] text-white transition duration-200 flex items-center justify-center space-x-2 shadow-md">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            <span x-text="isSubmitting ? 'Mengirim Pesanan...' : 'Kirim Pesanan ke Kasir'"></span>
                        </button>
                    @else
                        <button type="button" @click="openQrScannerModal()" 
                                class="w-full py-4 rounded-xl text-xs sm:text-sm font-bold bg-[#7A0C16] text-white hover:bg-[#5C060E] transition duration-200 flex items-center justify-center space-x-2 shadow-md cursor-pointer hover:scale-[1.01] active:scale-95">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                            <span>Scan QR Code Meja Sekarang</span>
                        </button>
                    @endif
                </form>
            </div>
        </div>
        
    </div>

    <!-- Floating Cart Button (Mobile Only) -->
    <div x-show="totalCount > 0" x-transition.opacity
         class="fixed bottom-20 left-4 right-4 max-w-md mx-auto z-30 lg:hidden">
        <button @click="openDrawer = true" 
                class="w-full bg-[#7A0C16] text-white font-bold py-3.5 px-6 rounded-2xl shadow-xl shadow-red-955/20 flex items-center justify-between transition duration-200 hover:scale-[1.01] active:scale-95">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span class="text-sm font-semibold" x-text="totalCount + ' Item'"></span>
            </div>
            <span class="text-sm font-black" x-text="'Bayar: Rp ' + formatRupiah(totalPrice)"></span>
        </button>
    </div>

    <!-- Sliding Checkout Cart Drawer (Mobile Only) -->
    <div x-show="openDrawer" x-transition.opacity class="fixed inset-0 bg-black/60 z-30 flex items-end justify-center p-0 md:p-4 max-w-md mx-auto lg:hidden" x-cloak>
        <div @click.away="openDrawer = false" 
             class="w-full bg-white rounded-t-3xl md:rounded-3xl p-6 max-h-[90vh] overflow-y-auto flex flex-col justify-between border-t border-gray-200 shadow-2xl"
             x-show="openDrawer" x-transition:enter="transition ease-out duration-300 transform translate-y-full" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200 transform translate-y-full">
            
            <!-- Header Drawer -->
            <div class="flex items-center justify-between pb-4 border-b border-gray-200 mb-4">
                <h2 class="text-base font-bold text-gray-900 flex items-center space-x-2">
                    <svg class="w-5 h-5 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span>Keranjang Pesanan</span>
                </h2>
                <button @click="openDrawer = false" class="text-gray-400 hover:text-gray-900 font-bold text-xl">&times;</button>
            </div>

            <!-- Items List -->
            <div class="space-y-3 max-h-[30vh] overflow-y-auto mb-4 pr-1">
                <template x-for="item in cart" :key="item.id">
                    <div class="p-2.5 bg-gray-50 rounded-xl border border-gray-100 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="min-w-0 pr-2">
                                <h4 class="text-xs font-bold text-gray-900 truncate" x-text="item.name"></h4>
                                <span class="text-[10px] text-[#7A0C16] font-bold" x-text="'Rp ' + formatRupiah(item.price)"></span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <button type="button" @click="decrementItem(item.id)" class="w-5 h-5 text-xs text-gray-600 bg-white hover:bg-gray-100 border border-gray-200 rounded flex items-center justify-center font-bold shadow-sm">-</button>
                                <span class="text-xs text-gray-800 font-bold w-4 text-center" x-text="item.qty"></span>
                                <button type="button" @click="incrementItem(item.id, item.max)" class="w-5 h-5 text-xs text-gray-600 bg-white hover:bg-gray-100 border border-gray-200 rounded flex items-center justify-center font-bold shadow-sm">+</button>
                            </div>
                        </div>
                        <input type="text" x-model="item.note" @input="saveCart()" maxlength="255"
                               placeholder="Catatan menu ini (opsional)..."
                               class="w-full bg-white border border-gray-200 rounded-lg py-1 px-2 text-[11px] text-gray-800 placeholder-gray-400 focus:border-[#7A0C16] focus:ring-0">
                    </div>
                </template>
            </div>

            <!-- Checkout Form Mobile -->
            <form action="{{ route('pelanggan.checkout') }}" method="POST" class="space-y-4" id="checkout-form-mobile" @submit.prevent="handleCheckoutSubmit($event)">
                @csrf
                <input type="hidden" name="cart_items" :value="JSON.stringify(cart)">
                
                <!-- Table Status Banner -->
                <div class="p-3.5 rounded-xl border {{ session('table_id') ? 'bg-green-50 border-green-200 text-green-800' : 'bg-amber-50 border-amber-200 text-amber-800' }} text-xs">
                    @if(session('table_id'))
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <span>Meja Terpilih: <strong class="text-[#7A0C16] text-sm">{{ $table ? $table->nomor_meja : 'Meja' }}</strong></span>
                            </div>
                            <a href="{{ route('pelanggan.table.clear') }}" class="text-red-600 hover:underline text-[10px] font-bold">Ganti Meja</a>
                        </div>
                    @else
                        <div @click="openQrScannerModal()" class="space-y-1.5 cursor-pointer hover:bg-amber-100/60 p-1 rounded-lg transition">
                            <div class="flex items-center justify-between">
                                <span class="font-bold flex items-center space-x-1.5 text-amber-900">
                                    <svg class="w-4 h-4 text-amber-600 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                    <span>Belum Scan QR Meja</span>
                                </span>
                                <span class="text-[10px] font-bold text-[#7A0C16] underline">Scan Camera &rarr;</span>
                            </div>
                            <p class="text-[11px] text-amber-800 font-light leading-relaxed">Silakan scan QR Code yang tertera pada meja Anda untuk memesan makanan/minuman.</p>
                        </div>
                    @endif
                </div>

                @if(session('table_id'))
                    <!-- Nama Pemesan -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Atas Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" required 
                               placeholder="Masukkan nama Anda (misal: Budi)..." 
                               class="w-full bg-white border border-gray-250 rounded-lg py-2.5 px-3 text-xs text-gray-800 focus:border-[#7A0C16] focus:ring-0">
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Metode Pembayaran</label>
                        <div class="px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 flex items-center justify-between shadow-xs">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                <span>Bayar Langsung di Kasir</span>
                            </div>
                            <span class="px-2 py-0.5 bg-[#7A0C16]/10 text-[#7A0C16] text-[10px] font-bold rounded">Kasir</span>
                        </div>
                        <input type="hidden" name="metode_bayar" value="kasir">
                    </div>
                @endif

                <!-- Final Calculations -->
                <div class="pt-2 border-t border-gray-250 text-sm space-y-1.5 text-gray-650">
                    <div class="flex justify-between">
                        <span>Total Items</span>
                        <span x-text="totalCount + ' porsi'"></span>
                    </div>
                    <div class="flex justify-between font-bold text-gray-900 text-base">
                        <span>Grand Total</span>
                        <span class="text-[#7A0C16] font-extrabold" x-text="'Rp ' + formatRupiah(totalPrice)"></span>
                    </div>
                </div>

                <!-- Submit -->
                @if(session('table_id'))
                    <button type="submit" :disabled="isSubmitting"
                            :class="isSubmitting ? 'opacity-60 cursor-not-allowed' : 'hover:bg-[#5C060E]'"
                            class="w-full py-3.5 rounded-xl text-xs font-bold bg-[#7A0C16] text-white transition duration-200 flex items-center justify-center space-x-2 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        <span x-text="isSubmitting ? 'Mengirim Pesanan...' : 'Kirim Pesanan ke Kasir'"></span>
                    </button>
                @else
                    <button type="button" @click="openQrScannerModal()" 
                            class="w-full py-3.5 rounded-xl text-xs font-bold bg-[#7A0C16] text-white hover:bg-[#5C060E] transition duration-200 flex items-center justify-center space-x-2 shadow-sm cursor-pointer hover:scale-[1.01] active:scale-95">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                        <span>Scan QR Code Meja Sekarang</span>
                    </button>
                @endif
            </form>
        </div>
    </div>

    <!-- QR Camera Scanner Modal -->
    <div x-show="showQrModal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 flex items-center justify-center p-4" x-cloak x-transition.opacity>
        <div @click.away="closeQrScannerModal()" class="w-full max-w-md bg-white rounded-3xl p-6 border border-gray-100 space-y-5 text-center shadow-2xl relative overflow-hidden">
            
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <div class="flex items-center space-x-2 text-left">
                    <div class="p-2 bg-[#7A0C16]/10 text-[#7A0C16] rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm">Pindai QR Code Meja</h3>
                        <p class="text-[10px] text-gray-500">Arahkan kamera ke stiker QR Meja Restoran</p>
                    </div>
                </div>
                <button @click="closeQrScannerModal()" class="text-gray-400 hover:text-gray-600 font-bold text-xl p-1">&times;</button>
            </div>

            <!-- Live Camera Scanner Viewport -->
            <div class="w-60 h-60 mx-auto relative rounded-3xl border-2 border-dashed border-[#7A0C16]/50 flex items-center justify-center overflow-hidden bg-gray-900 shadow-inner">
                <!-- Live Video Stream -->
                <video id="qr-webcam-preview" autoplay playsinline muted class="w-full h-full object-cover rounded-3xl"></video>
                <canvas id="qr-canvas" class="hidden"></canvas>
                
                <!-- Animated Scanner Laser -->
                <div class="absolute inset-x-0 h-1 bg-red-500 shadow-[0_0_12px_rgba(239,68,68,0.9)] animate-scanner-laser top-0"></div>

                <!-- Radar Target Reticle -->
                <div class="absolute inset-8 border-2 border-[#7A0C16]/60 rounded-2xl pointer-events-none"></div>
                <div class="absolute inset-12 border border-white/20 rounded-xl pointer-events-none"></div>

                <div class="absolute bottom-2 inset-x-2 bg-black/60 backdrop-blur-xs py-1 px-2 rounded-lg text-[10px] text-white font-medium truncate" x-text="qrScanText">
                </div>
            </div>

            <!-- Fast Table Select Options (Click to check-in) -->
            <div class="space-y-2 pt-2 border-t border-gray-100">
                <span class="text-[11px] font-bold text-gray-700 block uppercase tracking-wider">Atau Pilih Nomor Meja Langsung:</span>
                <div class="grid grid-cols-3 gap-2 max-h-36 overflow-y-auto p-1">
                    @foreach($tables as $t)
                        <button type="button" @click="selectTableDirectly('{{ $t->table_token ?: $t->id }}')"
                                class="py-2 px-3 rounded-xl border text-xs font-bold transition flex items-center justify-center space-x-1
                                       {{ session('table_id') == $t->id ? 'bg-[#7A0C16] text-white border-[#7A0C16] shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-800 hover:bg-[#7A0C16] hover:text-white' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span>{{ $t->nomor_meja }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="pt-2 border-t border-gray-100">
                <button type="button" @click="closeQrScannerModal()" 
                        class="w-full py-2.5 bg-gray-100 border border-gray-300 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
function cartApp() {
    return {
        cart: [],
        openDrawer: false,
        metodeBayar: 'tunai',
        totalCount: 0,
        totalPrice: 0,
        activeFormId: 'checkout-form-mobile',
        isSubmitting: false,
        showQrModal: false,
        qrScanText: 'Kamera Inisialisasi...',
        webcamStream: null,
        qrScanAnimation: null,

        initCart() {
            // Read from localStorage
            const localCart = localStorage.getItem('namdu_cart');
            if (localCart) {
                this.cart = JSON.parse(localCart);
                this.recalculate();
            }

            // Listen for open-qr-modal event from header or warning banner
            window.addEventListener('open-qr-modal', () => {
                this.openQrScannerModal();
            });
        },

        openQrScannerModal() {
            this.showQrModal = true;
            this.startQrCamera();
        },

        closeQrScannerModal() {
            this.stopQrCamera();
            this.showQrModal = false;
        },

        startQrCamera() {
            this.qrScanText = 'Menghubungkan Kamera...';
            this.$nextTick(() => {
                const video = document.getElementById('qr-webcam-preview');
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
                        .then((stream) => {
                            this.webcamStream = stream;
                            if (video) {
                                video.srcObject = stream;
                                video.setAttribute('playsinline', true);
                                video.play();
                                this.qrScanAnimation = requestAnimationFrame(() => this.tickScanQr());
                            }
                            this.qrScanText = 'Arahkan kamera ke QR Code meja...';
                        })
                        .catch((err) => {
                            console.warn("Camera access denied or unavailable: ", err);
                            this.qrScanText = 'Kamera tidak aktif. Silakan pilih nomor meja di bawah ini.';
                        });
                } else {
                    this.qrScanText = 'Browser tidak mendukung kamera. Silakan pilih nomor meja.';
                }
            });
        },

        tickScanQr() {
            if (!this.showQrModal) return;

            const video = document.getElementById('qr-webcam-preview');
            const canvas = document.getElementById('qr-canvas');

            if (video && video.readyState === video.HAVE_ENOUGH_DATA && canvas) {
                const ctx = canvas.getContext('2d');
                canvas.height = video.videoHeight;
                canvas.width = video.videoWidth;
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                
                let decodedData = null;

                // 1. Try jsQR library if available
                if (typeof jsQR !== 'undefined') {
                    const code = jsQR(imageData.data, imageData.width, imageData.height, {
                        inversionAttempts: "dontInvert",
                    });
                    if (code && code.data) {
                        decodedData = code.data;
                    }
                }

                if (decodedData) {
                    this.qrScanText = '✓ QR Code Terbaca! Memproses...';
                    this.stopQrCamera();

                    // Check if QR data contains table URL or token/ID
                    if (decodedData.includes('/dine-in/table/')) {
                        const token = decodedData.split('/dine-in/table/').pop().split(/[?#]/)[0].trim();
                        window.location.href = "{{ url('/dine-in/table') }}/" + token;
                        return;
                    } else if (decodedData.trim().startsWith('tbl_') || !isNaN(decodedData.trim())) {
                        window.location.href = "{{ url('/dine-in/table') }}/" + decodedData.trim();
                        return;
                    } else {
                        try {
                            const parsedUrl = new URL(decodedData);
                            window.location.href = parsedUrl.href;
                            return;
                        } catch (e) {
                            alert('Format QR Code: ' + decodedData);
                            this.closeQrScannerModal();
                            return;
                        }
                    }
                }
            }

            if (this.showQrModal) {
                this.qrScanAnimation = requestAnimationFrame(() => this.tickScanQr());
            }
        },

        stopQrCamera() {
            if (this.qrScanAnimation) {
                cancelAnimationFrame(this.qrScanAnimation);
                this.qrScanAnimation = null;
            }
            if (this.webcamStream) {
                this.webcamStream.getTracks().forEach(track => track.stop());
                this.webcamStream = null;
            }
        },

        selectTableDirectly(id) {
            if (id) {
                window.location.href = "{{ url('/dine-in/table') }}/" + id;
            }
        },

        saveCart() {
            localStorage.setItem('namdu_cart', JSON.stringify(this.cart));
            this.recalculate();
        },

        addToCart(product) {
            const item = this.cart.find(i => i.id === product.id);
            if (item) {
                if (item.qty < product.max) {
                    item.qty++;
                }
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    qty: 1,
                    max: product.max,
                    note: ''
                });
            }
            this.saveCart();
        },

        incrementItem(id, max) {
            const item = this.cart.find(i => i.id === id);
            if (item && item.qty < max) {
                item.qty++;
                this.saveCart();
            }
        },

        decrementItem(id) {
            const itemIndex = this.cart.findIndex(i => i.id === id);
            if (itemIndex > -1) {
                const item = this.cart[itemIndex];
                item.qty--;
                if (item.qty <= 0) {
                    this.cart.splice(itemIndex, 1);
                }
                this.saveCart();
            }
        },

        getItemQty(id) {
            const item = this.cart.find(i => i.id === id);
            return item ? item.qty : 0;
        },

        recalculate() {
            this.totalCount = this.cart.reduce((sum, item) => sum + item.qty, 0);
            this.totalPrice = this.cart.reduce((sum, item) => sum + (item.qty * item.price), 0);
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        },

        // Checkout Submit handler (prevent double submit)
        handleCheckoutSubmit(event) {
            if (this.isSubmitting) {
                return;
            }
            this.isSubmitting = true;
            this.activeFormId = event.target.id;
            document.getElementById(this.activeFormId).submit();
        }
    }
}
</script>
@endsection
