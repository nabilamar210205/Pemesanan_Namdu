@extends('layouts.pelanggan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" id="history-tracking-root">
    <div class="flex items-center justify-between">
        <h2 class="text-base font-bold text-gray-900 flex items-center space-x-2">
            <svg class="w-5 h-5 text-[#7A0C16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span>Riwayat & Tracking Pesanan</span>
        </h2>
        <span class="text-[10px] text-gray-600 bg-gray-100 border border-gray-200 px-2.5 py-1 rounded-lg font-semibold shadow-sm">
            {{ $orders->count() }} Transaksi
        </span>
    </div>

    <!-- Orders List -->
    <div class="space-y-4" id="history-orders-list">
        @forelse($orders as $order)
            @php
                $isPaid = optional($order->payment)->status_bayar === 'sudah_bayar';
                $progressPercent = match ($order->status_order) {
                    'selesai' => 100,
                    'siap_diambil' => 75,
                    'diproses' => $isPaid ? 50 : 35,
                    default => 15,
                };
                $statusLabel = match ($order->status_order) {
                    'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                    'diproses' => $isPaid ? 'Sedang Disiapkan' : 'Menunggu Bayar di Kasir',
                    'siap_diambil' => 'Siap Disajikan / Diambil',
                    'selesai' => 'Selesai',
                    default => ucfirst(str_replace('_', ' ', $order->status_order)),
                };
                $badgeColors = [
                    'menunggu_konfirmasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'diproses' => $isPaid ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-rose-50 text-rose-700 border-rose-200',
                    'siap_diambil' => 'bg-purple-50 text-purple-700 border-purple-200',
                    'selesai' => 'bg-green-50 text-green-700 border-green-200'
                ];
                $kitchenStatus = $order->stationStatus('kitchen');
                $barStatus = $order->stationStatus('bar');
                $stationText = fn ($st) => match ($st) {
                    'selesai' => 'Selesai',
                    'siap_diambil' => 'Siap',
                    'diproses' => 'Diproses',
                    default => 'Menunggu',
                };
            @endphp
            <a href="{{ route('pelanggan.order.status', $order->id) }}" 
               class="block bg-white border border-gray-200 rounded-2xl p-5 shadow-sm transition-all duration-300 hover:shadow-md hover:border-[#7A0C16]/40 relative overflow-hidden group">
                
                <div class="flex justify-between items-start gap-2 mb-3">
                    <div>
                        <span class="text-[10px] text-gray-400 font-bold block uppercase tracking-wider">Tanggal - Kode</span>
                        <h3 class="text-xs font-bold text-gray-900 leading-tight mt-0.5">
                            {{ $order->created_at->format('d M H:i') }} &bull; {{ $order->kode_order }}
                        </h3>
                    </div>
                    <div class="flex items-center gap-1.5 flex-wrap justify-end">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $isPaid ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                            {{ $isPaid ? 'Lunas' : 'Belum Bayar' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold border {{ $badgeColors[$order->status_order] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

                <!-- Smooth Mini Progress Stepper -->
                <div class="mb-3.5 bg-gray-50/80 border border-gray-100 rounded-xl p-3 space-y-2">
                    <div class="w-full h-1.5 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-700 ease-out {{ $order->status_order === 'selesai' ? 'bg-emerald-600' : 'bg-[#7A0C16]' }}"
                             style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <div class="flex justify-between text-[9px] font-semibold text-gray-500">
                        <span class="{{ $progressPercent >= 15 ? 'text-gray-800 font-bold' : '' }}">1. Konfirmasi</span>
                        <span class="{{ $progressPercent >= 35 ? 'text-gray-800 font-bold' : '' }}">2. Bayar & Proses</span>
                        <span class="{{ $progressPercent >= 75 ? 'text-gray-800 font-bold' : '' }}">3. Siap</span>
                        <span class="{{ $progressPercent >= 100 ? 'text-emerald-700 font-bold' : '' }}">4. Selesai</span>
                    </div>

                    @if($isPaid && ($kitchenStatus || $barStatus))
                        <div class="pt-1.5 border-t border-gray-200/70 flex flex-wrap gap-2 text-[10px]">
                            @if($kitchenStatus)
                                <span class="px-2 py-0.5 rounded bg-white border border-gray-200 text-gray-700 font-semibold">
                                    Dapur: <strong class="text-[#7A0C16]">{{ $stationText($kitchenStatus) }}</strong>
                                </span>
                            @endif
                            @if($barStatus)
                                <span class="px-2 py-0.5 rounded bg-white border border-gray-200 text-gray-700 font-semibold">
                                    Bar: <strong class="text-purple-700">{{ $stationText($barStatus) }}</strong>
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Items overview -->
                <p class="text-[11px] text-gray-600 truncate mb-3 font-normal">
                    @foreach($order->orderItems as $item)
                        {{ $item->menu->nama_menu }} (x{{ $item->qty }}){{ !$loop->last ? ', ' : '' }}
                    @endforeach
                </p>

                <!-- Footer info -->
                <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-[11px]">
                    <div class="flex items-center space-x-2 text-gray-500 font-medium">
                        <span class="capitalize">{{ str_replace('_', ' ', $order->tipe_pesanan) }}</span>
                        @if($order->table)
                            <span>&bull; {{ $order->table->nomor_meja }}</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <span class="text-gray-400">Total:</span>
                            <strong class="text-[#7A0C16] text-xs sm:text-sm font-extrabold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                        </div>
                        <span class="text-[10px] font-bold text-[#7A0C16] group-hover:translate-x-0.5 transition-transform">
                            Detail &rarr;
                        </span>
                    </div>
                </div>

            </a>
        @empty
            <div class="text-center py-16 bg-white border border-gray-200 rounded-2xl shadow-sm">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <h3 class="text-sm font-bold text-gray-900">Belum Ada Riwayat Pesanan</h3>
                <p class="text-xs text-gray-550 mt-1 font-light">Lakukan pesanan terlebih dahulu di menu utama.</p>
                <a href="{{ route('pelanggan.menu') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl text-xs font-bold bg-[#7A0C16] text-white hover:bg-[#5C060E] transition shadow-sm">
                    Pesan Sekarang
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const refreshHistorySmoothly = async () => {
        try {
            const res = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) return;
            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newRoot = doc.getElementById('history-orders-list');
            const curRoot = document.getElementById('history-orders-list');
            if (newRoot && curRoot && newRoot.innerHTML !== curRoot.innerHTML) {
                curRoot.innerHTML = newRoot.innerHTML;
            }
        } catch (e) {
            console.warn('Smooth history tracking error:', e);
        }
    };

    // Smooth background sync without full page reload
    setInterval(refreshHistorySmoothly, 3500);
});
</script>
@endsection
