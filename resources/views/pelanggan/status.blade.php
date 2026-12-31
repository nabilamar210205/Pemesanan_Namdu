@extends('layouts.pelanggan')

@section('content')
@php
    $statusOrder = $order->status_order;
    $isWait = $statusOrder === 'menunggu_konfirmasi';
    $isProcessed = in_array($statusOrder, ['diproses', 'siap_diambil', 'selesai']);
    $isPaid = optional($order->payment)->status_bayar === 'sudah_bayar';
    $isPrep = $statusOrder === 'diproses';
    $isReady = in_array($statusOrder, ['siap_diambil', 'selesai']);
    $isReadyNow = $statusOrder === 'siap_diambil';
    $isDone = $statusOrder === 'selesai';

    $progressHeight = match ($statusOrder) {
        'selesai' => '100%',
        'siap_diambil' => '66%',
        'diproses' => '33%',
        default => '0%',
    };

    $kitchenStatus = $order->stationStatus('kitchen');
    $barStatus = $order->stationStatus('bar');
    $stationBadge = function ($st) {
        return match ($st) {
            'selesai' => ['text' => 'Selesai', 'cls' => 'bg-green-50 text-green-700 border-green-200'],
            'siap_diambil' => ['text' => 'Siap Disajikan', 'cls' => 'bg-purple-50 text-purple-700 border-purple-200'],
            'diproses' => ['text' => 'Sedang Disiapkan', 'cls' => 'bg-blue-50 text-blue-700 border-blue-200'],
            default => ['text' => 'Menunggu Kasir', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
        };
    };
    $itemsHash = md5($order->orderItems->pluck('status_item')->join(','));
@endphp

<div class="max-w-2xl mx-auto space-y-6 transition-opacity duration-300 ease-out"
     id="status-tracking-container"
     data-order-status="{{ $statusOrder }}"
     data-payment-status="{{ optional($order->payment)->status_bayar }}"
     data-items-hash="{{ $itemsHash }}">

    <!-- Thank You Card -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center shadow-sm relative overflow-hidden transition-all duration-300">
        <div class="w-12 h-12 bg-green-50 border border-green-200 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
        <h2 class="font-bold text-gray-900 text-base">Terima Kasih Atas Pesanan Anda</h2>
        <p class="text-xs text-gray-500 mt-1">Pesanan Anda telah diterima dan diteruskan ke kasir & dapur.</p>
        
        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-left">
            <div>
                <span class="text-[10px] text-gray-400 font-bold block uppercase tracking-wider">Kode Pesanan</span>
                <span class="text-sm font-black text-gray-800">{{ $order->kode_order }}</span>
            </div>
            <div class="text-right">
                <span class="text-[10px] text-gray-400 font-bold block uppercase tracking-wider">Total</span>
                <span class="text-sm font-extrabold text-[#7A0C16]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Real-time Status Stepper -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 space-y-6 shadow-sm transition-all duration-300">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3 gap-2 flex-wrap">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-sm text-gray-900">Pelacakan Status Pesanan</h3>
                @if(!$isDone)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                        </span>
                        Live
                    </span>
                @endif
            </div>
            <span class="text-[10px] text-gray-600 bg-gray-100 border border-gray-200 px-2.5 py-0.5 rounded-lg capitalize font-bold">
                Dine In (Meja {{ $order->table ? $order->table->nomor_meja : '-' }})
            </span>
        </div>

        <!-- Stepper Steps (Dine-In) -->
        <div class="relative pl-10 space-y-6">
            <!-- Base track -->
            <div class="absolute left-[13px] top-3 bottom-3 w-[2px] bg-gray-100 rounded-full overflow-hidden">
                <!-- Animated progress fill -->
                <div class="w-full rounded-full transition-all duration-700 ease-out {{ $isDone ? 'bg-green-500' : 'bg-[#7A0C16]' }}"
                     style="height: {{ $progressHeight }};"></div>
            </div>
            
            <!-- Step 1: Menunggu Konfirmasi -->
            <div class="relative">
                <span class="absolute -left-10 top-0.5 w-7 h-7 rounded-full flex items-center justify-center border-2 text-[11px] font-bold transition-all duration-500 ease-out
                    {{ $isProcessed ? 'bg-green-600 border-green-600 text-white shadow-sm' : ($isWait ? 'bg-[#7A0C16] border-[#7A0C16] text-white shadow-md shadow-red-900/20' : 'bg-white border-gray-200 text-gray-400') }}">
                    @if($isWait)
                        <span class="absolute inset-0 rounded-full bg-[#7A0C16]/30 animate-ping"></span>
                    @endif
                    <span class="relative">@if($isProcessed) ✓ @else 1 @endif</span>
                </span>
                <div>
                    <h4 class="text-xs font-bold transition-colors duration-300 {{ $isWait ? 'text-[#7A0C16]' : ($isProcessed ? 'text-gray-800' : 'text-gray-400') }}">Menunggu Konfirmasi</h4>
                    <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">Kasir sedang menunggu konfirmasi pembayaran Anda, silakan datang ke kasir untuk melakukan pembayaran.</p>
                </div>
            </div>

            <!-- Step 2: Sedang Diproses -->
            <div class="relative">
                <span class="absolute -left-10 top-0.5 w-7 h-7 rounded-full flex items-center justify-center border-2 text-[11px] font-bold transition-all duration-500 ease-out
                    {{ $isReady ? 'bg-green-600 border-green-600 text-white shadow-sm' : ($isPrep ? 'bg-[#7A0C16] border-[#7A0C16] text-white shadow-md shadow-red-900/20' : 'bg-white border-gray-200 text-gray-400') }}">
                    @if($isPrep)
                        <span class="absolute inset-0 rounded-full bg-[#7A0C16]/30 animate-ping"></span>
                    @endif
                    <span class="relative">@if($isReady) ✓ @else 2 @endif</span>
                </span>
                <div>
                    @if($isPrep && !$isPaid)
                        <h4 class="text-xs font-bold text-[#7A0C16] transition-colors duration-300">Menunggu Pembayaran di Kasir</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">Pesanan telah dikonfirmasi kasir. Silakan lakukan pembayaran di kasir agar pesanan diteruskan ke Dapur & Bar.</p>
                    @else
                        <h4 class="text-xs font-bold transition-colors duration-300 {{ $isPrep ? 'text-[#7A0C16]' : ($isReady ? 'text-gray-800' : 'text-gray-400') }}">Pesanan Sedang Diproses</h4>
                        <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">Dapur (makanan) & Bar (minuman) sedang menyiapkan pesanan Anda secara terpisah.</p>
                    @endif

                    @if($isPaid && $statusOrder !== 'menunggu_konfirmasi' && ($kitchenStatus || $barStatus))
                        <div class="mt-2.5 grid grid-cols-1 sm:grid-cols-2 gap-2">
                            @if($kitchenStatus)
                                @php $kb = $stationBadge($kitchenStatus); @endphp
                                <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-200 text-[11px] transition-all duration-300">
                                    <span class="font-bold text-gray-700">Dapur (Makanan)</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border transition-all duration-300 {{ $kb['cls'] }}">{{ $kb['text'] }}</span>
                                </div>
                            @endif
                            @if($barStatus)
                                @php $bb = $stationBadge($barStatus); @endphp
                                <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-gray-50 border border-gray-200 text-[11px] transition-all duration-300">
                                    <span class="font-bold text-gray-700">Bar (Minuman)</span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border transition-all duration-300 {{ $bb['cls'] }}">{{ $bb['text'] }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <!-- Step 3: Siap Diambil / Disajikan -->
            <div class="relative">
                <span class="absolute -left-10 top-0.5 w-7 h-7 rounded-full flex items-center justify-center border-2 text-[11px] font-bold transition-all duration-500 ease-out
                    {{ $isDone ? 'bg-green-600 border-green-600 text-white shadow-sm' : ($isReadyNow ? 'bg-[#7A0C16] border-[#7A0C16] text-white shadow-md shadow-red-900/20' : 'bg-white border-gray-200 text-gray-400') }}">
                    @if($isReadyNow)
                        <span class="absolute inset-0 rounded-full bg-[#7A0C16]/30 animate-ping"></span>
                    @endif
                    <span class="relative">@if($isDone) ✓ @else 3 @endif</span>
                </span>
                <div>
                    <h4 class="text-xs font-bold transition-colors duration-300 {{ $isReadyNow ? 'text-[#7A0C16]' : ($isDone ? 'text-gray-800' : 'text-gray-400') }}">Pesanan Siap Disajikan / Diambil</h4>
                    <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">Pesanan Anda selesai disiapkan dan sedang diantar ke meja atau siap diambil.</p>
                </div>
            </div>

            <!-- Step 4: Selesai -->
            <div class="relative">
                <span class="absolute -left-10 top-0.5 w-7 h-7 rounded-full flex items-center justify-center border-2 text-[11px] font-bold transition-all duration-500 ease-out
                    {{ $isDone ? 'bg-green-600 border-green-600 text-white shadow-md shadow-green-500/25' : 'bg-white border-gray-200 text-gray-400' }}">
                    @if($isDone) ✓ @else 4 @endif
                </span>
                <div>
                    <h4 class="text-xs font-bold transition-colors duration-300 {{ $isDone ? 'text-green-700' : 'text-gray-400' }}">Selesai</h4>
                    <p class="text-[11px] text-gray-500 mt-0.5 leading-relaxed">Pesanan telah diselesaikan. Selamat menikmati hidangan Anda!</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Order Summary Details -->
    <div class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm transition-all duration-300">
        <h3 class="font-bold text-xs text-gray-800 uppercase tracking-wider border-b border-gray-100 pb-2">Detail Pesanan</h3>
        
        <!-- List of items -->
        <div class="space-y-3.5">
            @foreach($order->orderItems as $item)
                @php
                    $isBarItem = optional(optional($item->menu)->category)->station === 'bar';
                    $itemStat = $statusOrder === 'menunggu_konfirmasi' ? 'menunggu_konfirmasi' : ($item->status_item ?? 'diproses');
                    $itemBadge = match ($itemStat) {
                        'selesai' => ['text' => 'Selesai', 'cls' => 'bg-green-50 text-green-700 border-green-200'],
                        'siap_diambil' => ['text' => 'Siap', 'cls' => 'bg-purple-50 text-purple-700 border-purple-200'],
                        'diproses' => ['text' => 'Diproses', 'cls' => 'bg-blue-50 text-blue-700 border-blue-200'],
                        default => ['text' => 'Menunggu', 'cls' => 'bg-amber-50 text-amber-700 border-amber-200'],
                    };
                @endphp
                <div class="flex justify-between items-start gap-3 text-xs">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <h4 class="font-bold text-gray-900">{{ $item->menu->nama_menu }}</h4>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $isBarItem ? 'bg-cyan-50 text-cyan-700 border border-cyan-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $isBarItem ? 'Bar' : 'Kitchen' }}
                            </span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold border transition-all duration-300 {{ $itemBadge['cls'] }}">
                                {{ $itemBadge['text'] }}
                            </span>
                        </div>
                        <span class="text-[10px] text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                        @if($item->catatan)
                            <span class="block text-[10px] italic text-amber-700 mt-0.5">Catatan: "{{ $item->catatan }}"</span>
                        @endif
                    </div>
                    <span class="font-extrabold text-gray-800 flex-shrink-0 whitespace-nowrap">Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <!-- Meta info -->
        <div class="pt-4 border-t border-gray-100 text-[11px] text-gray-600 space-y-2">
            <div class="flex justify-between">
                <span class="text-gray-500">Atas Nama</span>
                <span class="font-bold text-gray-800">{{ $order->nama_pemesan ?? 'Pelanggan' }}</span>
            </div>
            @if($order->table)
                <div class="flex justify-between">
                    <span class="text-gray-500">Nomor Meja</span>
                    <span class="font-bold text-[#7A0C16]">{{ $order->table->nomor_meja }}</span>
                </div>
            @endif
            <div class="flex justify-between">
                <span class="text-gray-500">Metode Bayar</span>
                <span class="font-bold text-gray-800 capitalize">{{ $order->payment->metode_bayar }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Status Bayar</span>
                <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold border transition-all duration-300
                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'Lunas' : 'Belum Bayar' }}
                </span>
            </div>
            @if($order->catatan)
                <div class="pt-3 border-t border-gray-100">
                    <span class="text-gray-400 block mb-1">Catatan Pesanan:</span>
                    <p class="italic text-gray-600 bg-gray-50 border border-gray-200 p-2.5 rounded-lg">"{{ $order->catatan }}"</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Clear local storage cart since order is placed successfully
        if (localStorage.getItem('namdu_cart')) {
            localStorage.removeItem('namdu_cart');
        }

        const container = document.getElementById('status-tracking-container');
        let currentStatus = container?.dataset.orderStatus || '{{ $order->status_order }}';
        let currentPayment = container?.dataset.paymentStatus || '{{ optional($order->payment)->status_bayar }}';
        let currentItemsHash = container?.dataset.itemsHash || '{{ $itemsHash }}';
        let isRefreshing = false;

        const smoothRefreshStatus = async () => {
            if (isRefreshing) return;
            isRefreshing = true;
            try {
                const htmlRes = await fetch(window.location.href, {
                    headers: { 'Accept': 'text/html' }
                });
                if (!htmlRes.ok) return;
                const html = await htmlRes.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const next = doc.getElementById('status-tracking-container');
                const curr = document.getElementById('status-tracking-container');
                if (next && curr) {
                    curr.classList.add('opacity-60');
                    await new Promise((r) => setTimeout(r, 180));
                    curr.innerHTML = next.innerHTML;
                    curr.dataset.orderStatus = next.dataset.orderStatus || currentStatus;
                    curr.dataset.paymentStatus = next.dataset.paymentStatus || currentPayment;
                    curr.dataset.itemsHash = next.dataset.itemsHash || currentItemsHash;
                    currentStatus = curr.dataset.orderStatus;
                    currentPayment = curr.dataset.paymentStatus;
                    currentItemsHash = curr.dataset.itemsHash;
                    requestAnimationFrame(() => curr.classList.remove('opacity-60'));
                }
            } catch (e) {
                console.warn('Smooth status refresh error:', e);
            } finally {
                isRefreshing = false;
            }
        };

        // Lightweight polling fallback (every 2.5s)
        setInterval(async () => {
            try {
                const res = await fetch('{{ route("pelanggan.order.status", $order->id) }}', {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (
                        data.status_order !== currentStatus ||
                        data.status_bayar !== currentPayment ||
                        (data.items_hash && data.items_hash !== currentItemsHash)
                    ) {
                        currentStatus = data.status_order;
                        currentPayment = data.status_bayar;
                        currentItemsHash = data.items_hash;
                        await smoothRefreshStatus();
                    }
                }
            } catch (e) {
                console.warn('Live status polling error:', e);
            }
        }, 2500);

        // Instant WebSocket update via Reverb/Echo if connected
        if (window.Echo) {
            try {
                window.Echo.channel('order-status-channel.' + '{{ $order->id }}')
                    .listen('.order.status.updated', async () => {
                        await smoothRefreshStatus();
                    });
            } catch (e) {
                console.warn('Order status Echo subscription error:', e);
            }
        }
    });
</script>
@endsection
