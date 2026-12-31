@extends('layouts.namdu')

@section('header_title', 'Dashboard Statistik Admin')

@section('content')
<div class="space-y-8" x-data="adminDashboard()">
    
    <!-- 1. Financial & Net Profit Statistics (BOM Integration) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Revenue Today -->
        <div class="glass-panel rounded-2xl p-5 border border-[#7A0C16]/20 relative overflow-hidden shadow-sm bg-white">
            <div class="flex items-center space-x-3.5">
                <div class="p-3 bg-[#7A0C16]/10 text-[#7A0C16] rounded-xl flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M10 6h4" /></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 font-bold uppercase tracking-wider block truncate">Omzet Hari Ini</span>
                    <span class="text-lg font-black text-gray-900 mt-0.5 block truncate">Rp {{ number_format($revenueToday, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">{{ $totalOrdersToday }} transaksi terbayar</span>
                </div>
            </div>
        </div>

        <!-- Net Profit Today -->
        <div class="glass-panel rounded-2xl p-5 border border-emerald-300 relative overflow-hidden shadow-sm bg-gradient-to-br from-emerald-50/50 to-white">
            <div class="flex items-center space-x-3.5">
                <div class="p-3 bg-emerald-600 text-white rounded-xl shadow-xs flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center space-x-1.5">
                        <span class="text-[11px] text-emerald-800 font-bold uppercase tracking-wider block">Laba Bersih Hari Ini</span>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            {{ $profitMarginToday }}% Margin
                        </span>
                    </div>
                    <span class="text-lg font-black text-emerald-900 mt-0.5 block truncate">Rp {{ number_format($netProfitToday, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-emerald-700 font-medium block mt-0.5">Est. HPP Bahan: Rp {{ number_format($hppToday, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Revenue Month -->
        <div class="glass-panel rounded-2xl p-5 border border-blue-200/80 relative overflow-hidden shadow-sm bg-white">
            <div class="flex items-center space-x-3.5">
                <div class="p-3 bg-blue-50 text-blue-700 rounded-xl flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                </div>
                <div class="min-w-0">
                    <span class="text-[11px] text-gray-500 font-bold uppercase tracking-wider block truncate">Omzet Bulan Ini</span>
                    <span class="text-lg font-black text-gray-900 mt-0.5 block truncate">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-gray-400 block mt-0.5">Minggu Ini: Rp {{ number_format($revenueWeek, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Net Profit Month -->
        <div class="glass-panel rounded-2xl p-5 border border-teal-300 relative overflow-hidden shadow-sm bg-gradient-to-br from-teal-50/50 to-white">
            <div class="flex items-center space-x-3.5">
                <div class="p-3 bg-teal-600 text-white rounded-xl shadow-xs flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z" /></svg>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center space-x-1.5">
                        <span class="text-[11px] text-teal-800 font-bold uppercase tracking-wider block">Laba Bersih Bulan Ini</span>
                        <span class="px-1.5 py-0.2 rounded text-[9px] font-extrabold bg-teal-100 text-teal-800 border border-teal-200">
                            {{ $profitMarginMonth }}%
                        </span>
                    </div>
                    <span class="text-lg font-black text-teal-900 mt-0.5 block truncate">Rp {{ number_format($netProfitMonth, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-teal-700 font-medium block mt-0.5">Est. Total HPP: Rp {{ number_format($hppMonth, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- 2. Operational Orders Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Total Orders Today -->
        <div class="glass-panel rounded-2xl p-5 border border-gray-200/70 flex items-center space-x-4 shadow-sm bg-white">
            <div class="p-3 bg-gray-100 text-gray-700 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Total Pesanan Hari Ini</span>
                <span class="text-xl font-black text-gray-900 mt-1 block">{{ $totalOrdersToday }} Order</span>
            </div>
        </div>

        <!-- Orders Pending -->
        <div class="glass-panel rounded-2xl p-5 border border-amber-200/70 flex items-center space-x-4 shadow-sm bg-white">
            <div class="p-3 bg-amber-50 text-amber-700 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Menunggu Konfirmasi</span>
                <span class="text-xl font-black text-gray-900 mt-1 block">{{ $totalOrdersPending }} Order</span>
            </div>
        </div>

        <!-- Orders Processed -->
        <div class="glass-panel rounded-2xl p-5 border border-blue-200/70 flex items-center space-x-4 shadow-sm bg-white">
            <div class="p-3 bg-blue-50 text-blue-700 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Sedang Diproses</span>
                <span class="text-xl font-black text-gray-900 mt-1 block">{{ $totalOrdersProcessed }} Order</span>
            </div>
        </div>

    </div>

    <!-- 2. Table Monitor & Recent Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Table Monitor Panel -->
        <div class="glass-panel rounded-2xl p-5 border border-gray-200/70 lg:col-span-1 space-y-4 shadow-sm">
            <div class="border-b border-gray-200 pb-2">
                <h3 class="font-bold text-sm text-gray-900">Monitoring Status Meja</h3>
                <div class="flex items-center space-x-4 text-xs text-gray-600 mt-1 font-medium">
                    <span class="flex items-center space-x-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span>Kosong: {{ $emptyTables }}</span>
                    </span>
                    <span class="flex items-center space-x-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span>Terisi: {{ $occupiedTables }}</span>
                    </span>
                </div>
            </div>

            <!-- Tables Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-2 gap-3.5">
                @foreach(\App\Models\Table::orderBy('nomor_meja', 'asc')->get() as $table)
                    <div class="p-3.5 rounded-xl border flex flex-col items-center justify-center transition duration-200 hover:scale-105
                        {{ $table->status_meja === 'terisi' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' }}">
                        <span class="text-xs font-bold">{{ $table->nomor_meja }}</span>
                        <span class="text-[9px] uppercase tracking-wide font-extrabold mt-1
                            {{ $table->status_meja === 'terisi' ? 'text-rose-700' : 'text-emerald-700' }}">
                            {{ $table->status_meja }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Orders Panel -->
        <div class="glass-panel rounded-2xl p-5 border border-gray-200/70 lg:col-span-2 space-y-4 shadow-sm">
            <div class="border-b border-gray-200 pb-2">
                <h3 class="font-bold text-sm text-gray-900">Aktivitas Pesanan Terbaru</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                            <th class="p-3">Kode Order</th>
                            <th class="p-3">Tipe</th>
                            <th class="p-3">Lokasi / Penerima</th>
                            <th class="p-3">Status Order</th>
                            <th class="p-3">Status Bayar</th>
                            <th class="p-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="py-3.5 p-3 font-bold text-gray-900">{{ $order->kode_order }}</td>
                                <td class="py-3.5 p-3 capitalize font-medium text-gray-700">{{ str_replace('_', ' ', $order->tipe_pesanan) }}</td>
                                <td class="py-3.5 p-3 text-gray-700 font-medium">
                                    @if($order->tipe_pesanan === 'dine_in')
                                        Meja {{ $order->table ? $order->table->nomor_meja : 'N/A' }}
                                    @else
                                        {{ $order->delivery ? $order->delivery->nama_penerima : $order->nama_pemesan }}
                                    @endif
                                </td>
                                <td class="py-3.5 p-3">
                                    @php
                                        $orderStatusColors = [
                                            'menunggu_konfirmasi' => 'bg-amber-100 text-amber-800 border border-amber-200',
                                            'diproses' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                            'siap_diambil' => 'bg-purple-100 text-purple-800 border border-purple-200',
                                            'selesai' => 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                                        ];
                                    @endphp
                                    <span class="px-2.5 py-1 rounded text-[10px] font-bold capitalize {{ $orderStatusColors[$order->status_order] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ str_replace('_', ' ', $order->status_order) }}
                                    </span>
                                </td>
                                <td class="py-3.5 p-3">
                                    <span class="px-2.5 py-1 rounded text-[10px] font-bold 
                                        {{ $order->payment->status_bayar === 'sudah_bayar' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                        {{ $order->payment->status_bayar === 'sudah_bayar' ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                </td>
                                <td class="py-3.5 p-3 text-right font-black text-[#7A0C16]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">Belum ada aktivitas pesanan hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
function adminDashboard() {
    return {
        // We can add interactive metrics state here if needed
    }
}

document.addEventListener("DOMContentLoaded", () => {
    let currentHash = '{{ md5($revenueToday . "|" . $totalOrdersToday . "|" . $totalOrdersPending . "|" . $recentOrders->pluck("id")->join(",") . "|" . $recentOrders->pluck("updated_at")->join(",")) }}';

    // Live Auto-Polling (Every 4 seconds)
    setInterval(async () => {
        try {
            const res = await fetch('{{ route("admin.dashboard") }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                if (data.hash && data.hash !== currentHash) {
                    currentHash = data.hash;
                    window.location.reload();
                }
            }
        } catch(e) {
            console.warn('Admin polling error:', e);
        }
    }, 4000);

    // Listen on general orders channel to reload stats upon order created/completed via Echo if available
    if (window.Echo) {
        window.Echo.channel('orders-channel')
            .listen('.order.created', (e) => {
                window.location.reload();
            })
            .listen('.order.status.updated', (e) => {
                window.location.reload();
            });
    }
});
</script>
@endsection
