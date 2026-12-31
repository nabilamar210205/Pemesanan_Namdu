@extends('layouts.namdu')

@php
    $isBar = ($station ?? 'kitchen') === 'bar';
    $stationTitle = $isBar ? 'Dashboard Bar (Minuman)' : 'Dashboard Kitchen (Makanan)';
    $queueTitle = $isBar ? 'Antrean Bar (Minuman)' : 'Antrean Kitchen (Makanan)';
    $updateRoute = $isBar ? 'bar.orders.update-status' : 'kitchen.orders.update-status';
    $pollRoute = $isBar ? 'bar.dashboard' : 'kitchen.dashboard';
@endphp

@section('header_title', $stationTitle)

@section('content')
<div class="space-y-6">
    <!-- Summary bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h3 class="font-bold text-sm text-gray-900">{{ $queueTitle }}</h3>
            <p class="text-xs text-gray-500 font-normal mt-0.5">Menampilkan khusus pesanan {{ $isBar ? 'minuman (Coffee & Non-Coffee)' : 'makanan (Food & Snack)' }} berdasarkan waktu masuk</p>
        </div>
        <div class="flex space-x-4 text-xs font-bold">
            <span class="px-3 py-1.5 bg-blue-100 text-blue-800 border border-blue-200 rounded-xl">
                Diproses: {{ $orders->where('station_status', 'diproses')->count() }}
            </span>
            <span class="px-3 py-1.5 bg-purple-100 text-purple-800 border border-purple-200 rounded-xl">
                Siap Diambil: {{ $orders->where('station_status', 'siap_diambil')->count() }}
            </span>
        </div>
    </div>

    <!-- Active Orders Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($orders as $order)
            <div class="glass-panel rounded-2xl p-5 border border-gray-200 shadow-sm flex flex-col justify-between space-y-4 hover:scale-[1.01] transition duration-200">
                <!-- Header details -->
                <div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 bg-gray-100 border border-gray-200 rounded-md text-gray-700">
                                {{ str_replace('_', ' ', $order->tipe_pesanan) }}
                            </span>
                            <h4 class="font-black text-gray-900 text-base mt-1.5">{{ $order->kode_order }}</h4>
                        </div>
                        <span class="text-xs text-[#7A0C16] font-bold flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span>{{ $order->created_at->diffForHumans(null, true) }}</span>
                        </span>
                    </div>

                    <!-- Customer / Table info -->
                    <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 space-y-1">
                        @if($order->tipe_pesanan === 'dine_in')
                            <div>Lokasi: <strong class="text-[#7A0C16]">Meja {{ $order->table ? $order->table->nomor_meja : 'N/A' }}</strong></div>
                            <div>Atas Nama: <strong class="text-gray-900">{{ $order->nama_pemesan ?? 'N/A' }}</strong></div>
                        @else
                            <div>Tipe: <strong class="text-[#7A0C16]">Takeaway (POS Kasir)</strong></div>
                            <div>Atas Nama: <strong class="text-gray-900">{{ $order->nama_pemesan ?? 'Pelanggan' }}</strong></div>
                        @endif
                    </div>

                    <!-- Items ordered -->
                    <div class="mt-4 space-y-3">
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block border-b border-gray-200 pb-1">Daftar Menu</span>
                        @foreach($order->orderItems as $item)
                            <div class="flex justify-between items-start text-sm">
                                <div class="min-w-0">
                                    <span class="font-bold text-gray-900 text-sm">{{ $item->menu->nama_menu }}</span>
                                    <span class="text-xs text-gray-500 block">{{ $item->menu->category ? $item->menu->category->nama_kategori : '' }}</span>
                                    @if($item->catatan)
                                        <span class="inline-block mt-1 px-2 py-0.5 bg-amber-50 border border-amber-200 rounded text-[11px] italic text-amber-900">Catatan: "{{ $item->catatan }}"</span>
                                    @endif
                                </div>
                                <span class="text-base font-black text-[#7A0C16] px-2 py-0.5 bg-[#7A0C16]/10 rounded-lg">x{{ $item->qty }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Notes -->
                    @if($order->catatan)
                        <div class="mt-4 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs">
                            <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider block mb-1">Catatan Pesanan:</span>
                            <p class="text-amber-900 italic">"{{ $order->catatan }}"</p>
                        </div>
                    @endif
                </div>

                <!-- Action button -->
                <div class="pt-4 border-t border-gray-200">
                    @if($order->station_status === 'diproses')
                        <form action="{{ route($updateRoute, $order->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status_order" value="siap_diambil">
                            <button type="submit" class="w-full py-3 bg-[#7A0C16] hover:bg-[#5E0911] text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] transition duration-200">
                                {{ $isBar ? 'Minuman Siap Diambil' : 'Makanan Siap Diambil' }}
                            </button>
                        </form>
                    @elseif($order->station_status === 'siap_diambil')
                        <form action="{{ route($updateRoute, $order->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status_order" value="selesai">
                            <button type="submit" class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow-md hover:scale-[1.01] transition duration-200">
                                Tandai Selesai ({{ $isBar ? 'Bar' : 'Kitchen' }})
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full text-center py-20 glass-panel rounded-2xl text-gray-500 text-sm shadow-sm">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <span>Belum ada antrean pesanan di {{ $isBar ? 'bar' : 'kitchen' }}.</span>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        
        // Web Audio API Synthesizer beep function
        function playAlertBeep() {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                
                // Play triple high beep
                setTimeout(() => playTone(987.77, 0.12), 0); // B5
                setTimeout(() => playTone(987.77, 0.12), 150);
                setTimeout(() => playTone(1174.66, 0.25), 300); // D6

                function playTone(freq, duration) {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime);
                    gain.gain.setValueAtTime(0.3, ctx.currentTime);
                    osc.start();
                    osc.stop(ctx.currentTime + duration);
                }
            } catch(e) {
                console.error("Synthesizer beep failure: ", e);
            }
        }

        // Initial state hash calculation
        let currentHash = '{{ md5($orders->pluck("id")->join(",") . "|" . $orders->pluck("station_status")->join(",") . "|" . $orders->pluck("updated_at")->join(",")) }}';
        let currentDiprosesCount = {{ $orders->where('station_status', 'diproses')->count() }};

        // Live Auto-Polling (Every 3 seconds)
        setInterval(async () => {
            try {
                const res = await fetch('{{ route($pollRoute) }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.hash && data.hash !== currentHash) {
                        if (data.diproses_count > currentDiprosesCount) {
                            playAlertBeep();
                        }
                        currentHash = data.hash;
                        setTimeout(() => window.location.reload(), 400);
                    }
                }
            } catch(e) {
                console.warn('Kitchen polling error:', e);
            }
        }, 3000);

        // Listen for status updates in real-time via Echo if available
        if (window.Echo) {
            window.Echo.channel('orders-channel')
                .listen('.order.status.updated', (e) => {
                    if (e.order.status_order === 'diproses') {
                        playAlertBeep();
                        setTimeout(() => {
                            window.location.reload();
                        }, 800);
                    } else {
                        window.location.reload();
                    }
                })
                .listen('.order.created', (e) => {
                    console.log('New raw order created:', e);
                });
        }
    });
</script>
@endsection
