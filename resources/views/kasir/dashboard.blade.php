@extends('layouts.namdu')

@section('header_title', 'Dashboard Kasir')

@section('content')
<div class="space-y-6" x-data="cashierDashboardApp()">
    
    <!-- Top summary metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-panel rounded-2xl p-5 border border-amber-200/70 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-amber-50 text-amber-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Menunggu Konfirmasi</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $pending_orders->count() }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-blue-200/70 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-blue-50 text-blue-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Sedang Diproses</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $active_orders->where('status_order', 'diproses')->count() }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-purple-200/70 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-purple-50 text-purple-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Siap Diambil</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $active_orders->where('status_order', 'siap_diambil')->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Search / Filter Pesanan by Atas Nama (Select2) -->
    @php
        $allKasirOrders = $pending_orders->concat($active_orders);
    @endphp
    <div class="glass-panel rounded-2xl p-4 border border-gray-200/70 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center space-x-2 text-xs font-bold text-gray-700 uppercase tracking-wider flex-shrink-0">
            <svg class="w-4 h-4 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <span>Cari Pesanan (Atas Nama):</span>
        </div>
        <div class="flex items-center gap-2 flex-grow max-w-xl">
            <select id="kasir-order-search" x-model="searchOrderId" class="w-full bg-white border border-gray-300 rounded-xl py-2 px-3 text-xs text-gray-900">
                <option value="">-- Tampilkan Semua Pesanan ({{ $allKasirOrders->count() }}) --</option>
                @foreach($allKasirOrders as $ko)
                    <option value="{{ $ko->id }}">
                        {{ $ko->nama_pemesan ?? 'Pelanggan' }} — {{ $ko->kode_order }} ({{ $ko->table ? $ko->table->nomor_meja : 'Takeaway' }})
                    </option>
                @endforeach
            </select>
            <button type="button" x-show="searchOrderId !== ''" x-cloak @click="clearOrderSearch()"
                    class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 transition flex-shrink-0">
                Reset
            </button>
        </div>
    </div>

    <!-- Real-time Order Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Column 1: Awaiting Confirmation -->
        <div class="space-y-4">
            <div class="flex items-center pb-2 border-b border-gray-200">
                <h3 class="font-bold text-base text-gray-900">Konfirmasi Pesanan Masuk ({{ $pending_orders->count() }})</h3>
            </div>

            <div class="space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                @forelse($pending_orders as $order)
                    <div x-show="searchOrderId === '' || searchOrderId == '{{ $order->id }}'"
                         class="glass-panel rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-amber-400 transition duration-200 space-y-4 relative">
                        <!-- Top block -->
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2 py-0.5 bg-amber-100 text-amber-800 border border-amber-200 text-[10px] font-bold rounded capitalize">
                                    {{ str_replace('_', ' ', $order->tipe_pesanan) }}
                                </span>
                                <h4 class="font-black text-gray-900 mt-1 text.sm">{{ $order->kode_order }}</h4>
                            </div>
                            <span class="text-xs text-gray-500 font-medium">{{ $order->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Customer Details / Table -->
                        <div class="text-xs text-gray-700 bg-gray-50 border border-gray-200 p-3 rounded-xl space-y-1">
                            @if($order->tipe_pesanan === 'dine_in')
                                <div>Meja: <strong class="text-[#7A0C16]">{{ $order->table ? $order->table->nomor_meja : 'N/A' }}</strong></div>
                                <div>Atas Nama: <strong class="text-gray-900">{{ $order->nama_pemesan ?? 'N/A' }}</strong></div>
                            @else
                                <div>Penerima: <strong class="text-gray-900">{{ !empty($order->nama_pemesan) ? $order->nama_pemesan : ($order->delivery && $order->delivery->nama_penerima ? $order->delivery->nama_penerima : 'Konsumen POS') }}</strong></div>
                                <div>No. HP: <span class="text-gray-900">{{ $order->delivery ? $order->delivery->no_hp : '' }}</span></div>
                                <div class="truncate">Alamat: <span class="text-gray-600">{{ $order->delivery ? $order->delivery->alamat : '' }}</span></div>
                            @endif
                            @if($order->catatan)
                                <div class="pt-1.5 border-t border-gray-200 text-xs text-[#7A0C16] italic">Catatan: "{{ $order->catatan }}"</div>
                            @endif
                        </div>

                        <!-- Items List -->
                        <div class="space-y-2.5">
                            @foreach($order->orderItems as $item)
                                <div class="flex justify-between items-start text-xs">
                                    <div>
                                        <span class="text-gray-700 font-normal">{{ $item->menu->nama_menu }} <strong class="text-gray-900">x{{ $item->qty }}</strong></span>
                                        @if($item->catatan)
                                            <span class="block text-[11px] italic text-amber-700">Catatan: "{{ $item->catatan }}"</span>
                                        @endif
                                    </div>
                                    <span class="font-semibold text-gray-600">Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Action footer -->
                        <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-gray-500 block font-bold uppercase">Grand Total</span>
                                <span class="text-sm font-black text-[#7A0C16]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="flex space-x-2">
                                <button type="button"
                                        @click="openEditModal({{ $order->id }}, '{{ $order->kode_order }}', @js($order->catatan ?? ''), @js($order->orderItems->map(fn($it) => ['id' => $it->menu_id, 'name' => $it->menu->nama_menu, 'price' => (float)$it->harga, 'qty' => (int)$it->qty, 'note' => $it->catatan ?? ''])->values()))"
                                        class="px-3.5 py-2 bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 font-bold text-xs rounded-xl transition">
                                    Edit Pesanan
                                </button>
                                <form action="{{ route('kasir.orders.confirm', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5E0911] hover:scale-105 active:scale-95 transition shadow-sm">
                                        Konfirmasi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 glass-panel rounded-2xl text-gray-500 text-xs shadow-sm">
                        Belum ada pesanan masuk.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Column 2: Active & Ready Orders -->
        <div class="space-y-4">
            <div class="flex items-center pb-2 border-b border-gray-200">
                <h3 class="font-bold text-base text-gray-900">Pembayaran & Antrean Produksi ({{ $active_orders->count() }})</h3>
            </div>

            <div class="space-y-4 max-h-[65vh] overflow-y-auto pr-1">
                @forelse($active_orders as $order)
                    <div x-show="searchOrderId === '' || searchOrderId == '{{ $order->id }}'"
                         class="glass-panel rounded-2xl p-5 border border-gray-200 shadow-sm hover:border-blue-400 transition duration-200 space-y-4 relative">
                        <!-- Top block -->
                        <div class="flex justify-between items-start">
                            <div class="flex items-center space-x-2">
                                <span class="px-2 py-0.5 bg-blue-100 text-blue-800 border border-blue-200 text-[10px] font-bold rounded capitalize">
                                    {{ str_replace('_', ' ', $order->tipe_pesanan) }}
                                </span>
                                <!-- Preparation status -->
                                @php
                                    $statusColors = [
                                        'diproses' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                        'siap_diambil' => 'bg-amber-100 text-amber-800 border border-amber-200',
                                        'sedang_diantar' => 'bg-purple-100 text-purple-800 border border-purple-200'
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded border capitalize {{ $statusColors[$order->status_order] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ str_replace('_', ' ', $order->status_order) }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-500 font-medium">{{ $order->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Customer Details / Table -->
                        <div class="text-xs text-gray-700 bg-gray-50 border border-gray-200 p-3 rounded-xl">
                            @if($order->tipe_pesanan === 'dine_in')
                                <div>Meja: <strong class="text-[#7A0C16]">{{ $order->table ? $order->table->nomor_meja : 'N/A' }}</strong></div>
                                <div>Atas Nama: <strong class="text-gray-900">{{ $order->nama_pemesan ?? 'N/A' }}</strong></div>
                            @else
                                <div>Penerima: <strong class="text-gray-900">{{ !empty($order->nama_pemesan) ? $order->nama_pemesan : ($order->delivery && $order->delivery->nama_penerima ? $order->delivery->nama_penerima : 'Konsumen POS') }}</strong></div>
                                @if($order->delivery && $order->delivery->jarak)
                                    <div class="mt-0.5">Jarak: <span class="text-gray-900">{{ $order->delivery->jarak }} KM</span> (Ongkir: <span class="text-[#7A0C16] font-bold">Rp {{ number_format($order->delivery->ongkir, 0, ',', '.') }}</span>)</div>
                                @endif
                            @endif
                            <div class="flex items-center justify-between mt-1.5 pt-1.5 border-t border-gray-200">
                                <span>Bayar: <strong class="text-gray-900 capitalize">{{ $order->payment->metode_bayar }}</strong></span>
                                <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase
                                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'Lunas (Masuk Kitchen/Bar)' : 'Belum Bayar (Menunggu Pelunasan)' }}
                                </span>
                            </div>
                        </div>

                        <!-- Action footer -->
                        <div class="pt-4 border-t border-gray-200 flex items-center justify-between gap-2 flex-wrap">
                            <div>
                                <span class="text-[10px] text-gray-500 block font-bold uppercase">Grand Total</span>
                                <span class="text-sm font-black text-[#7A0C16]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="flex flex-wrap gap-2">
                                <button type="button"
                                        onclick="window.printOrderReceipt({{ $order->id }}, @js($order->kode_order))"
                                        class="px-3 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 font-bold text-xs rounded-xl border border-gray-200 transition cursor-pointer">
                                    Cetak Struk
                                </button>

                                 @if($order->payment->status_bayar === 'belum_bayar')
                                     <button type="button"
                                             @click="openEditModal({{ $order->id }}, '{{ $order->kode_order }}', @js($order->catatan ?? ''), @js($order->orderItems->map(fn($it) => ['id' => $it->menu_id, 'name' => $it->menu->nama_menu, 'price' => (float)$it->harga, 'qty' => (int)$it->qty, 'note' => $it->catatan ?? ''])->values()))"
                                             class="px-3 py-2 bg-amber-50 text-amber-800 hover:bg-amber-100 border border-amber-200 font-bold text-xs rounded-xl transition">
                                         Edit Pesanan
                                     </button>
                                     <button type="button" @click="openPayModal({{ $order->id }}, '{{ $order->kode_order }}', {{ $order->total_harga }})"
                                             class="px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl hover:scale-105 active:scale-95 transition shadow-sm">
                                         Konfirmasi Bayar
                                     </button>
                                 @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 glass-panel rounded-2xl text-gray-500 text-xs shadow-sm">
                        Belum ada pesanan aktif.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Modal Konfirmasi Pembayaran dengan Uang Kembalian -->
    <div x-show="showPayModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" x-cloak x-transition>
        <div @click.away="showPayModal = false" class="w-full max-w-md bg-white rounded-2xl p-6 border border-gray-200 space-y-4 shadow-2xl">
            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                <h4 class="font-bold text-gray-900 text-sm">Proses Pembayaran Kasir</h4>
                <button @click="showPayModal = false" class="text-gray-400 hover:text-gray-900 font-bold text-lg">&times;</button>
            </div>

            <div class="text-xs space-y-1 text-gray-700">
                <div>Kode Pesanan: <strong class="text-gray-900" x-text="payOrder.kode"></strong></div>
                <div>Total Tagihan: <strong class="text-[#7A0C16] font-bold" x-text="'Rp ' + formatRupiah(payOrder.total)"></strong></div>
            </div>

            <form :action="'{{ url('kasir/orders') }}/' + payOrder.id + '/mark-paid'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Metode Pembayaran</label>
                    <div class="grid grid-cols-3 gap-2 p-1 bg-gray-100 border border-gray-200 rounded-xl">
                        <button type="button" @click="metodeBayar = 'tunai'"
                                :class="metodeBayar === 'tunai' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-2 text-xs rounded-lg transition">
                            Tunai (Cash)
                        </button>
                        <button type="button" @click="metodeBayar = 'qris'; uangBayar = payOrder.total"
                                :class="metodeBayar === 'qris' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-2 text-xs rounded-lg transition">
                            QRIS
                        </button>
                        <button type="button" @click="metodeBayar = 'debit'; uangBayar = payOrder.total"
                                :class="metodeBayar === 'debit' ? 'bg-[#7A0C16] text-white font-bold shadow-sm' : 'text-gray-600 hover:text-gray-900'"
                                class="py-2 text-xs rounded-lg transition">
                            Debit
                        </button>
                    </div>
                    <input type="hidden" name="metode_bayar" :value="metodeBayar">
                </div>

                <div x-show="metodeBayar === 'tunai'">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Uang Diterima (Tunai)</label>
                    <input type="number" name="uang_bayar" x-model.number="uangBayar" :required="metodeBayar === 'tunai'" :min="metodeBayar === 'tunai' ? payOrder.total : 0"
                           class="w-full bg-white border border-gray-300 rounded-lg py-2.5 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div x-show="metodeBayar !== 'tunai'" class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-800 font-medium">
                    Pembayaran non-tunai (<span class="uppercase font-bold" x-text="metodeBayar"></span>) diproses sesuai nominal tagihan pas.
                </div>

                <!-- Live Change Calculator -->
                <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Tagihan</span>
                        <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(payOrder.total)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Jumlah Bayar</span>
                        <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(metodeBayar === 'tunai' ? (uangBayar || 0) : payOrder.total)"></span>
                    </div>
                    <div class="flex justify-between pt-1.5 border-t border-gray-200 text-sm" x-show="metodeBayar === 'tunai'">
                        <span class="text-gray-700 font-bold">Uang Kembalian</span>
                        <span class="font-black text-emerald-700" x-text="'Rp ' + formatRupiah(kembalian)"></span>
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" @click="showPayModal = false"
                            class="px-4 py-2 bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" :disabled="metodeBayar === 'tunai' && uangBayar < payOrder.total"
                            :class="uangBayar < payOrder.total ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-emerald-700 text-white hover:bg-emerald-800 shadow-sm'"
                            class="px-4 py-2 text-xs font-bold rounded-lg hover:scale-105 transition">
                        Konfirmasi & Lunas
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Pesanan (Atas Persetujuan Pelanggan) -->
    <div x-show="showEditModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" x-cloak x-transition>
        <div @click.away="showEditModal = false" class="w-full max-w-lg bg-white rounded-2xl p-6 border border-gray-200 space-y-4 shadow-2xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Edit Pesanan Pelanggan</h4>
                    <p class="text-[11px] text-gray-500">Kode: <strong class="text-[#7A0C16]" x-text="editOrder.kode"></strong> (Perubahan atas persetujuan pelanggan)</p>
                </div>
                <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-900 font-bold text-lg">&times;</button>
            </div>

            <!-- Add Menu Selector -->
            <div class="flex gap-2">
                <select x-model="selectedMenuId" class="flex-grow bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                    <option value="">-- Pilih Menu untuk Ditambahkan --</option>
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}" data-name="{{ $m->nama_menu }}" data-price="{{ $m->harga }}">
                            {{ $m->nama_menu }} (Rp {{ number_format($m->harga, 0, ',', '.') }}) {{ $m->stok <= 0 ? '[Habis]' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="button" @click="addEditMenu()"
                        class="px-3.5 py-2 bg-[#7A0C16] hover:bg-[#5E0911] text-white text-xs font-bold rounded-lg transition flex-shrink-0">
                    + Tambah
                </button>
            </div>

            <!-- Current Items List -->
            <div class="space-y-2 max-h-52 overflow-y-auto pr-1">
                <template x-for="(item, idx) in editItems" :key="item.id">
                    <div class="flex items-center justify-between p-2.5 bg-gray-50 border border-gray-200 rounded-xl text-xs">
                        <div class="min-w-0 pr-2">
                            <div class="font-bold text-gray-900 truncate" x-text="item.name"></div>
                            <div class="text-[11px] text-[#7A0C16] font-semibold" x-text="'Rp ' + formatRupiah(item.price)"></div>
                        </div>
                        <div class="flex items-center space-x-2 flex-shrink-0">
                            <button type="button" @click="decEditQty(idx)" class="w-6 h-6 bg-white border border-gray-300 rounded font-bold text-gray-700 hover:bg-gray-100">-</button>
                            <span class="font-bold text-gray-900 w-5 text-center" x-text="item.qty"></span>
                            <button type="button" @click="incEditQty(idx)" class="w-6 h-6 bg-white border border-gray-300 rounded font-bold text-gray-700 hover:bg-gray-100">+</button>
                            <button type="button" @click="removeEditItem(idx)" class="ml-1 px-2 py-1 bg-rose-50 text-rose-700 border border-rose-200 rounded text-[10px] font-bold hover:bg-rose-100">Hapus</button>
                        </div>
                    </div>
                </template>
                <div x-show="editItems.length === 0" class="text-center py-4 text-xs text-rose-600 font-semibold">
                    Minimal harus ada 1 menu dalam pesanan.
                </div>
            </div>

            <form :action="'{{ url('kasir/orders') }}/' + editOrder.id + '/update-items'" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="items_json" :value="JSON.stringify(editItems)">

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Catatan Pesanan</label>
                    <input type="text" name="catatan" x-model="editOrder.catatan" placeholder="Catatan tambahan pelanggan..."
                           class="w-full bg-white border border-gray-300 rounded-lg py-2 px-3 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
                </div>

                <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl flex justify-between items-center text-sm">
                    <span class="font-bold text-gray-700">Total Baru</span>
                    <span class="font-black text-[#7A0C16]" x-text="'Rp ' + formatRupiah(editTotal)"></span>
                </div>

                <div class="pt-2 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" @click="showEditModal = false"
                            class="px-4 py-2 bg-gray-100 border border-gray-200 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" :disabled="editItems.length === 0"
                            :class="editItems.length === 0 ? 'bg-gray-200 text-gray-400 cursor-not-allowed' : 'bg-[#7A0C16] text-white hover:bg-[#5E0911] shadow-sm'"
                            class="px-4 py-2 text-xs font-bold rounded-lg transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
const availableMenus = @js($menus->map(fn($m) => ['id' => $m->id, 'name' => $m->nama_menu, 'price' => (float)$m->harga])->values());

function cashierDashboardApp() {
    return {
        showPayModal: false,
        showEditModal: false,
        searchOrderId: '',
        payOrder: {
            id: '',
            kode: '',
            total: 0
        },
        metodeBayar: 'tunai',
        uangBayar: 0,
        editOrder: {
            id: '',
            kode: '',
            catatan: ''
        },
        editItems: [],
        selectedMenuId: '',
        
        get kembalian() {
            if (!this.uangBayar || this.uangBayar < this.payOrder.total) {
                return 0;
            }
            return this.uangBayar - this.payOrder.total;
        },

        get editTotal() {
            return this.editItems.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        clearOrderSearch() {
            this.searchOrderId = '';
            if (window.jQuery) {
                jQuery('#kasir-order-search').val('').trigger('change.select2');
            }
        },

        openPayModal(id, kode, total) {
            this.payOrder = { id, kode, total };
            this.metodeBayar = 'tunai';
            this.uangBayar = total;
            this.showPayModal = true;
        },

        openEditModal(id, kode, catatan, items) {
            this.editOrder = { id, kode, catatan: catatan || '' };
            this.editItems = JSON.parse(JSON.stringify(items || []));
            this.selectedMenuId = '';
            this.showEditModal = true;
        },

        addEditMenu() {
            if (!this.selectedMenuId) return;
            const menu = availableMenus.find(m => m.id == this.selectedMenuId);
            if (!menu) return;
            const existing = this.editItems.find(i => i.id == menu.id);
            if (existing) {
                existing.qty++;
            } else {
                this.editItems.push({ id: menu.id, name: menu.name, price: menu.price, qty: 1, note: '' });
            }
            this.selectedMenuId = '';
            if (window.jQuery) {
                jQuery(this.$el).find('select').val('').trigger('change.select2');
            }
        },

        incEditQty(idx) {
            this.editItems[idx].qty++;
        },

        decEditQty(idx) {
            if (this.editItems[idx].qty > 1) {
                this.editItems[idx].qty--;
            } else {
                this.removeEditItem(idx);
            }
        },

        removeEditItem(idx) {
            this.editItems.splice(idx, 1);
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID').format(number);
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    
    // Web Audio API Synthesizer beep function
    function playAlertBeep() {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            
            // Play double high beep
            setTimeout(() => playTone(880, 0.15), 0);
            setTimeout(() => playTone(880, 0.15), 200);

            function playTone(freq, duration) {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, ctx.currentTime);
                gain.gain.setValueAtTime(0.4, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + duration);
            }
        } catch(e) {
            console.error("Synthesizer beep failure: ", e);
        }
    }

    let currentHash = '{{ md5($pending_orders->pluck("id")->join(",") . "|" . $active_orders->pluck("id")->join(",") . "|" . $active_orders->pluck("status_order")->join(",") . "|" . $active_orders->pluck("updated_at")->join(",")) }}';
    let currentPendingCount = {{ $pending_orders->count() }};

    // Live Auto-Polling (Every 3 seconds)
    setInterval(async () => {
        try {
            const res = await fetch('{{ route("kasir.dashboard") }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data.hash && data.hash !== currentHash) {
                    if (data.pending_count > currentPendingCount) {
                        playAlertBeep();
                    }
                    currentHash = data.hash;
                    setTimeout(() => window.location.reload(), 400);
                }
            }
        } catch(e) {
            console.warn('Kasir polling error:', e);
        }
    }, 3000);

    // Listen for incoming orders in real-time via Echo if available
    if (window.Echo) {
        window.Echo.channel('orders-channel')
            .listen('.order.created', (e) => {
                playAlertBeep();
                setTimeout(() => {
                    window.location.reload();
                }, 800);
            });
    }

    // -----------------------------------------------------------------
    // AUTO-PRINT STRUK SETELAH PEMBAYARAN LUNAS (SESUAI PENGATURAN KASIR)
    // -----------------------------------------------------------------
    const autoPrintOrderId = @js(session('auto_print_order_id'));
    const autoPrintKodeOrder = @js(session('auto_print_kode_order'));
    if (autoPrintOrderId) {
        handleAutoPrintAfterPaid(autoPrintOrderId, autoPrintKodeOrder);
    }

    function showAutoPrintBanner(type, message, receiptUrl) {
        const existing = document.getElementById('auto-print-banner');
        if (existing) existing.remove();

        const colors = {
            ok: 'bg-emerald-50 border-emerald-200 text-emerald-800',
            err: 'bg-red-50 border-red-200 text-red-800',
            info: 'bg-blue-50 border-blue-200 text-blue-800',
        };
        const banner = document.createElement('div');
        banner.id = 'auto-print-banner';
        banner.className = `mb-4 p-4 rounded-xl border text-xs font-semibold shadow-sm flex flex-wrap items-center justify-between gap-3 ${colors[type] || colors.info}`;

        const msgSpan = document.createElement('span');
        msgSpan.textContent = message;
        banner.appendChild(msgSpan);

        if (receiptUrl) {
            const link = document.createElement('a');
            link.href = receiptUrl;
            link.target = '_blank';
            link.className = 'px-3 py-1.5 bg-white border border-current rounded-lg font-bold hover:opacity-80 transition';
            link.textContent = 'Buka / Cetak Struk';
            banner.appendChild(link);
        }

        const contentRoot = document.querySelector('[x-data="cashierDashboardApp()"]');
        if (contentRoot && contentRoot.parentNode) {
            contentRoot.parentNode.insertBefore(banner, contentRoot);
        }
    }

    async function handleAutoPrintAfterPaid(orderId, kodeOrder, forcePrint = false) {
        let settings = null;
        try {
            settings = JSON.parse(localStorage.getItem('namdu_kasir_printer_settings') || 'null');
        } catch (_) {}

        if (!settings) {
            settings = {
                auto_print: true,
                connection_type: 'usb',
                usb_mode: 'browser',
                usb_printer_name: '58mm Series Printer',
            };
        }

        const receiptUrl = `/kasir/orders/${orderId}/receipt`;
        if (!forcePrint && !settings.auto_print) {
            return;
        }

        // Jika USB Raw (Windows silent print) -> cetak langsung di background tanpa popup!
        if (settings.connection_type === 'usb' && settings.usb_mode === 'raw' && settings.usb_printer_name) {
            showAutoPrintBanner('info', `Mencetak struk ${kodeOrder || ''} otomatis ke printer USB "${settings.usb_printer_name}"...`, receiptUrl);
            try {
                const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const resp = await fetch(`/kasir/orders/${orderId}/print-usb`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ printer_name: settings.usb_printer_name }),
                });
                const data = await resp.json();
                if (resp.ok && data.success) {
                    showAutoPrintBanner('ok', `Struk ${kodeOrder || ''} berhasil dicetak otomatis ke "${settings.usb_printer_name}".`, null);
                } else {
                    showAutoPrintBanner('err', `Auto-print gagal: ${data.message || 'Periksa koneksi printer.'}`, receiptUrl);
                }
            } catch (err) {
                showAutoPrintBanner('err', `Auto-print gagal: ${err.message}`, receiptUrl);
            }
            return;
        }

        // Untuk Dialog Browser atau Bluetooth -> buka halaman struk dengan ?autoprint=1
        // Cetak di latar belakang lewat iframe tersembunyi (tanpa pindah halaman / tab baru)
        const autoUrl = `${receiptUrl}?autoprint=1`;
        showAutoPrintBanner('info', `Pembayaran ${kodeOrder || ''} lunas. Mencetak struk otomatis...`, null);

        const onMsg = (ev) => {
            if (ev.origin !== window.location.origin || !ev.data || ev.data.source !== 'namdu-receipt') return;
            if (ev.data.type === 'ok') {
                showAutoPrintBanner('ok', `Struk ${kodeOrder || ''} berhasil dicetak otomatis.`, null);
            } else if (ev.data.type === 'err') {
                showAutoPrintBanner('err', `Auto-print gagal: ${ev.data.message}`, autoUrl);
            }
        };
        window.addEventListener('message', onMsg);

        if (settings.connection_type === 'usb' && settings.usb_mode !== 'raw') {
            const w = window.open(autoUrl, 'namdu_receipt_print', 'width=360,height=560');
            if (w) {
                showAutoPrintBanner('ok', `Struk ${kodeOrder || ''} sedang dicetak otomatis.`, null);
            } else {
                showAutoPrintBanner('err', 'Pop-up cetak diblokir Chrome. Izinkan pop-up untuk namducoffe.my.id di address bar, atau klik tombol di bawah.', autoUrl);
            }
            return;
        }

        const wrap = document.createElement('div');
        wrap.setAttribute('aria-hidden', 'true');
        wrap.style.cssText = 'position:fixed;right:0;bottom:0;width:1px;height:1px;overflow:hidden;pointer-events:none;';
        const frame = document.createElement('iframe');
        frame.allow = 'bluetooth; serial';
        frame.src = `${autoUrl}&silent=1`;
        frame.style.cssText = 'width:100%;height:100%;border:0;';
        wrap.appendChild(frame);
        document.body.appendChild(wrap);
        setTimeout(() => wrap.remove(), 120000);
    }

    window.printOrderReceipt = function(orderId, kodeOrder) {
        handleAutoPrintAfterPaid(orderId, kodeOrder, true);
    };
});
</script>
@endsection
