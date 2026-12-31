@extends('layouts.namdu')

@section('header_title', 'Dashboard Kurir / Driver')

@section('content')
<div class="space-y-6" x-data="driverDashboardApp()">
    
    <!-- Top summary metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass-panel rounded-2xl p-5 border border-amber-200/80 flex items-center space-x-4 bg-amber-50/30">
            <div class="p-3.5 bg-[#7A0C16]/10 text-[#7A0C16] rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-600 font-semibold tracking-wider uppercase block">Siap Diambil</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $ready_deliveries->count() }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-purple-200/80 flex items-center space-x-4 bg-purple-50/30">
            <div class="p-3.5 bg-purple-100 text-purple-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V15a1 1 0 01-1 1h-2" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-600 font-semibold tracking-wider uppercase block">Pengantaran Aktif</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $active_deliveries->count() }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-green-200/80 flex items-center space-x-4 bg-green-50/30">
            <div class="p-3.5 bg-green-100 text-green-700 rounded-2xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M10 6h4" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-600 font-semibold tracking-wider uppercase block">Pendapatan Ongkir Hari Ini</span>
                <span class="text-2xl font-black text-emerald-700 mt-1 block">Rp {{ number_format($total_earnings, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Active Deliveries & Claim Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Column 1: Claiming and Upcoming deliveries -->
        <div class="space-y-6">
            
            <!-- Ready to deliver -->
            <div class="space-y-4">
                <div class="flex items-center space-x-2 pb-2 border-b border-gray-200">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                    <h3 class="font-bold text-base text-gray-900 font-sans">Pesanan Siap Diambil ({{ $ready_deliveries->count() }})</h3>
                </div>

                <div class="space-y-4 max-h-[40vh] overflow-y-auto pr-1">
                    @forelse($ready_deliveries as $order)
                        <div class="glass-panel rounded-2xl p-5 border border-amber-200 hover:border-amber-400 transition duration-200 space-y-4 relative shadow-xs">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-black text-gray-900 text-sm">{{ $order->kode_order }}</h4>
                                    <span class="text-[11px] text-gray-600 block mt-0.5">Jarak: <strong class="text-gray-900">{{ $order->delivery->jarak }} KM</strong></span>
                                </div>
                                <span class="text-[10px] text-gray-500 font-medium">{{ $order->created_at->diffForHumans() }}</span>
                            </div>

                            <!-- Destination -->
                            <div class="text-xs text-gray-700 bg-gray-50 border border-gray-200 p-3 rounded-xl space-y-1">
                                <div>Penerima: <strong class="text-gray-900">{{ $order->delivery->nama_penerima }}</strong></div>
                                <div>No. HP: <span class="text-gray-900 font-medium">{{ $order->delivery->no_hp }}</span></div>
                                <div class="truncate">Alamat: <span class="text-gray-600" title="{{ $order->delivery->alamat }}">{{ $order->delivery->alamat }}</span></div>
                            </div>

                            <!-- Total details & Claim button -->
                            <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-gray-500 block font-bold uppercase">Ongkos Kirim</span>
                                    <span class="text-sm font-black text-[#7A0C16]">Rp {{ number_format($order->delivery->ongkir, 0, ',', '.') }}</span>
                                </div>
                                
                                <form action="{{ route('driver.orders.take', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5C060E] transition shadow-xs">
                                        Ambil & Mulai Antar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 glass-panel rounded-2xl text-gray-500 text-xs">
                            Belum ada pesanan siap diantar.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Preparing deliveries in kitchen -->
            <div class="space-y-4">
                <div class="flex items-center space-x-2 pb-2 border-b border-gray-200">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                    <h3 class="font-bold text-base text-gray-700 font-sans">Sedang Disiapkan Dapur ({{ $preparing_deliveries->count() }})</h3>
                </div>

                <div class="space-y-3 max-h-[30vh] overflow-y-auto pr-1">
                    @forelse($preparing_deliveries as $order)
                        <div class="glass-panel rounded-xl p-3 border border-gray-200 flex justify-between items-center text-xs">
                            <div>
                                <h4 class="font-bold text-gray-900">{{ $order->kode_order }}</h4>
                                <span class="text-[10px] text-gray-600">Penerima: {{ $order->delivery->nama_penerima }} | Jarak: {{ $order->delivery->jarak }} KM</span>
                            </div>
                            <span class="px-2.5 py-1 bg-blue-100 text-blue-800 border border-blue-200 text-[10px] font-bold rounded-full">
                                Proses Dapur
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-6 glass-panel rounded-xl text-gray-500 text-xs">
                            Tidak ada pesanan sedang dimasak.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Column 2: Active tasks -->
        <div class="space-y-4">
            <div class="flex items-center space-x-2 pb-2 border-b border-gray-200">
                <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>
                <h3 class="font-bold text-base text-gray-900">Tugas Pengantaran Aktif ({{ $active_deliveries->count() }})</h3>
            </div>

            <div class="space-y-4 max-h-[75vh] overflow-y-auto pr-1">
                @forelse($active_deliveries as $order)
                    <div class="glass-panel rounded-2xl p-5 border border-purple-200 space-y-4 relative shadow-sm">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-black text-gray-900 text-sm">{{ $order->kode_order }}</h4>
                                <span class="text-[11px] text-[#7A0C16] font-bold block mt-0.5">Ongkir Anda: Rp {{ number_format($order->delivery->ongkir, 0, ',', '.') }}</span>
                            </div>
                            <span class="text-[10px] text-gray-500 font-medium">Diambil {{ $order->updated_at->diffForHumans() }}</span>
                        </div>

                        <!-- Client details -->
                        <div class="text-xs text-gray-700 bg-gray-50 border border-gray-200 p-4 rounded-xl space-y-2">
                            <div class="flex justify-between items-center">
                                <span>Penerima: <strong class="text-gray-900">{{ $order->delivery->nama_penerima }}</strong></span>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->delivery->no_hp) }}" target="_blank"
                                   class="px-2.5 py-1 bg-green-100 border border-green-300 text-green-800 hover:bg-green-700 hover:text-white rounded-lg text-[10px] font-bold transition flex items-center space-x-1 shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.513 2.262 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.457L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.42 9.864-9.852.002-2.63-1.023-5.101-2.887-6.968C16.582 1.916 14.11 0.89 11.48 0.89c-5.44 0-9.866 4.423-9.87 9.856 0 1.696.444 3.351 1.286 4.805L1.879 21.96l6.634-1.74c1.554.85 2.766 1.096 4.134.934zm10.203-7.25c-.27-.135-1.602-.79-1.85-.88-.25-.09-.432-.135-.612.135-.18.27-.7.88-.857 1.06-.157.18-.315.2-.585.065-.27-.135-1.14-.42-2.17-1.34-.8-.713-1.34-1.595-1.5-1.86-.16-.27-.015-.415.12-.55.125-.124.27-.315.405-.47.135-.16.18-.27.27-.45.09-.18.045-.34-.02-.475-.067-.135-.613-1.48-.84-2.02-.22-.53-.442-.46-.612-.46-.16 0-.342-.01-.522-.01-.18 0-.472.067-.72.34-.248.273-.948.927-.948 2.26 0 1.333.97 2.62 1.106 2.8.135.18 1.9 2.9 4.606 4.07.645.278 1.148.445 1.54.57.65.207 1.24.177 1.707.107.52-.078 1.602-.655 1.83-1.29.227-.63.227-1.17.157-1.285-.07-.115-.25-.2-.52-.335z"/></svg>
                                    <span>Chat WA</span>
                                </a>
                            </div>
                            <div>No. HP: <span class="text-gray-900 font-medium">{{ $order->delivery->no_hp }}</span></div>
                            <div>Jarak: <span class="text-gray-900 font-medium">{{ $order->delivery->jarak }} KM</span></div>
                            <div>Alamat: <span class="text-gray-800 font-semibold block bg-white p-2.5 rounded-lg border border-gray-300 mt-1 select-all shadow-xs">{{ $order->delivery->alamat }}</span></div>
                        </div>

                        <!-- Menu items list -->
                        <div class="space-y-2">
                            <span class="text-[10px] text-gray-500 block font-bold uppercase">Item Pesanan:</span>
                            @foreach($order->orderItems as $item)
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-gray-700">{{ $item->menu->nama_menu }} <strong class="text-gray-900">x{{ $item->qty }}</strong></span>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Action footer -->
                        <div class="pt-4 border-t border-gray-200 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] text-gray-500 block font-bold uppercase">COD / Total Tagihan</span>
                                <span class="text-sm font-black text-emerald-700">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <button type="button" @click="openCompleteModal({{ $order->id }}, '{{ $order->kode_order }}', {{ $order->total_harga }})"
                                    class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition shadow-xs">
                                Selesai & Bayar (COD)
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 glass-panel rounded-2xl text-gray-500 text-xs">
                        Belum ada tugas pengantaran aktif diambil.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Modal COD Completion with Change Calculator -->
    <div x-show="showCompleteModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 flex items-center justify-center p-4" x-cloak x-transition>
        <div @click.away="showCompleteModal = false" class="w-full max-w-md bg-white rounded-2xl p-6 border border-gray-200 space-y-4 shadow-xl">
            <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                <h4 class="font-bold text-gray-900 text-sm">Konfirmasi Pengantaran & COD</h4>
                <button @click="showCompleteModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <div class="text-xs space-y-1 text-gray-700 bg-gray-50 p-3 rounded-xl border border-gray-200">
                <div>Kode Pesanan: <strong class="text-gray-900" x-text="completeOrder.kode"></strong></div>
                <div>Tagihan COD: <strong class="text-emerald-700 font-black" x-text="'Rp ' + formatRupiah(completeOrder.total)"></strong></div>
            </div>

            <form :action="'{{ url('driver/orders') }}/' + completeOrder.id + '/complete'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <!-- Cash received input: defaults to 0 as requested -->
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Uang Tunai Diterima (Dari Konsumen)</label>
                    <input type="number" name="uang_bayar" x-model.number="uangBayar" required :min="completeOrder.total"
                           class="w-full bg-white border border-gray-300 rounded-lg py-2.5 px-3 text-sm text-gray-900 focus:border-[#7A0C16] focus:ring-0 shadow-sm"
                           placeholder="Contoh: 50000">
                </div>

                <!-- Live Change Calculator -->
                <div class="p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tagihan COD</span>
                        <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(completeOrder.total)"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Uang Diterima</span>
                        <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(uangBayar || 0)"></span>
                    </div>
                    <div class="flex justify-between pt-1.5 border-t border-gray-200 text-sm">
                        <span class="text-gray-800 font-bold">Uang Kembalian</span>
                        <span class="font-black text-emerald-700" x-text="'Rp ' + formatRupiah(kembalian)"></span>
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-200 flex justify-end space-x-2">
                    <button type="button" @click="showCompleteModal = false"
                            class="px-4 py-2 bg-gray-100 border border-gray-300 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" :disabled="uangBayar < completeOrder.total"
                            :class="uangBayar < completeOrder.total ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-emerald-700 text-white hover:bg-emerald-800'"
                            class="px-4 py-2 text-xs font-bold rounded-lg transition shadow-xs">
                        Konfirmasi Lunas & Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

</div>
@endsection

@section('scripts')
<script>
function driverDashboardApp() {
    return {
        showCompleteModal: false,
        completeOrder: {
            id: '',
            kode: '',
            total: 0
        },
        uangBayar: 0, // Default to 0 cash received input as requested
        
        get kembalian() {
            if (!this.uangBayar || this.uangBayar < this.completeOrder.total) {
                return 0;
            }
            return this.uangBayar - this.completeOrder.total;
        },

        openCompleteModal(id, kode, total) {
            this.completeOrder = { id, kode, total };
            this.uangBayar = 0; // Default to 0 cash received input as requested
            this.showCompleteModal = true;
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
            
            // Play double high beep (beep-beep)
            setTimeout(() => playTone(660, 0.15), 0);
            setTimeout(() => playTone(880, 0.15), 180);

            function playTone(freq, duration) {
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, ctx.currentTime);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + duration);
            }
        } catch(e) {
            console.error("Synthesizer beep failure: ", e);
        }
    }

    let currentHash = '{{ md5($ready_deliveries->pluck("id")->join(",") . "|" . $preparing_deliveries->pluck("id")->join(",") . "|" . $active_deliveries->pluck("id")->join(",") . "|" . $completed_deliveries->pluck("id")->join(",")) }}';
    let currentReadyCount = {{ $ready_deliveries->count() }};

    // Live Auto-Polling (Every 3.5 seconds)
    setInterval(async () => {
        try {
            const res = await fetch('{{ route("driver.dashboard") }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data.hash && data.hash !== currentHash) {
                    if (data.ready_count > currentReadyCount) {
                        playAlertBeep();
                    }
                    currentHash = data.hash;
                    setTimeout(() => window.location.reload(), 400);
                }
            }
        } catch(e) {
            console.warn('Driver polling error:', e);
        }
    }, 3500);

    // Listen for incoming delivery updates in real-time via Echo if available
    if (window.Echo) {
        window.Echo.channel('orders-channel')
            .listen('.order.status.updated', (e) => {
                if (e.order && e.order.tipe_pesanan === 'delivery' && e.order.status_order === 'siap_diambil') {
                    playAlertBeep();
                }
                setTimeout(() => {
                    window.location.reload();
                }, 800);
            });
    }
});
</script>
@endsection
