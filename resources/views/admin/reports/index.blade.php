@extends('layouts.namdu')

@section('header_title', 'Laporan Penjualan Harian/Mingguan/Bulanan')

@section('content')
<div class="space-y-6">
    <!-- Filter and Export Bar -->
    <div class="glass-panel rounded-2xl p-5 flex flex-col xl:flex-row xl:items-center justify-between gap-6 border border-gray-200/70 shadow-sm">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="bg-white border border-gray-300 rounded-xl px-4 py-2 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="bg-white border border-gray-300 rounded-xl px-4 py-2 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-0">
            </div>
            <div class="self-end">
                <button type="submit" class="px-5 py-2.5 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5E0911] hover:scale-105 transition shadow-sm">
                    Filter Laporan
                </button>
            </div>
        </form>

        <!-- Export Buttons -->
        <div class="flex items-center space-x-3 self-start xl:self-end">
            <a href="{{ route('admin.reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="px-4 py-2.5 bg-rose-700 hover:bg-rose-800 text-white font-bold text-xs rounded-xl hover:scale-105 transition flex items-center space-x-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>Unduh PDF</span>
            </a>
            <a href="{{ route('admin.reports.excel', ['start_date' => $startDate, 'end_date' => $endDate]) }}" 
               class="px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl hover:scale-105 transition flex items-center space-x-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>Unduh Excel</span>
            </a>
        </div>
    </div>

    <!-- Analytics summary metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="glass-panel rounded-2xl p-5 border border-gray-200/70 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-[#7A0C16]/10 text-[#7A0C16] rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1M10 6h4" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Total Pendapatan Terfilter</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="glass-panel rounded-2xl p-5 border border-gray-200/70 flex items-center space-x-4 shadow-sm">
            <div class="p-3.5 bg-gray-100 text-gray-700 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
            <div>
                <span class="text-xs text-gray-500 font-bold tracking-wider uppercase block">Total Transaksi Terfilter</span>
                <span class="text-2xl font-black text-gray-900 mt-1 block">{{ $total_transaksi }} Transaksi</span>
            </div>
        </div>
    </div>

    <!-- Payment Method Breakdown -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach(['tunai' => 'Tunai (Cash)', 'qris' => 'QRIS', 'debit' => 'Debit'] as $methodKey => $methodLabel)
            @php $stat = $paymentBreakdown->get($methodKey, ['jumlah' => 0, 'total' => 0]); @endphp
            <div class="glass-panel rounded-2xl p-4 border border-gray-200/70 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">{{ $methodLabel }}</span>
                    <span class="text-base font-black text-gray-900 mt-0.5 block">Rp {{ number_format($stat['total'], 0, ',', '.') }}</span>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-xs font-bold">{{ $stat['jumlah'] }}x</span>
            </div>
        @endforeach
        <div class="glass-panel rounded-2xl p-4 border border-[#7A0C16]/30 bg-[#7A0C16]/5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-[#7A0C16] uppercase tracking-wider block">Total Semua Metode</span>
                <span class="text-base font-black text-[#7A0C16] mt-0.5 block">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</span>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-[#7A0C16] text-white text-xs font-bold">{{ $total_transaksi }}x</span>
        </div>
    </div>

    <!-- Detailed Transactions Table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/70 shadow-sm">
        <div class="px-5 py-4 border-b border-gray-200 bg-gray-50/70 flex items-center justify-between">
            <h3 class="font-bold text-xs text-gray-800 uppercase tracking-wider">Rincian Transaksi Penjualan (Lunas)</h3>
            <span class="text-[11px] text-gray-500 font-semibold">{{ $transactions->count() }} transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-3.5">Kode Order</th>
                        <th class="p-3.5">Tanggal & Waktu</th>
                        <th class="p-3.5">Meja / Pemesan</th>
                        <th class="p-3.5">Rincian Menu</th>
                        <th class="p-3.5">Metode Bayar</th>
                        <th class="p-3.5">Kasir</th>
                        <th class="p-3.5 text-right">Total Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-gray-50 transition duration-150 align-top">
                            <td class="p-3.5 font-bold text-gray-900 whitespace-nowrap">{{ $trx->kode_order }}</td>
                            <td class="p-3.5 text-gray-600 whitespace-nowrap">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3.5 text-gray-700">
                                <span class="font-bold text-gray-900">{{ $trx->table ? $trx->table->nomor_meja : 'Takeaway' }}</span>
                                <span class="block text-[11px] text-gray-500">{{ $trx->nama_pemesan ?? 'Pelanggan' }}</span>
                            </td>
                            <td class="p-3.5 text-gray-700">
                                <ul class="space-y-0.5 text-[11px]">
                                    @foreach($trx->orderItems as $item)
                                        <li>{{ optional($item->menu)->nama_menu ?? 'Menu' }} <span class="font-bold text-gray-900">x{{ $item->qty }}</span></li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="p-3.5 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded bg-gray-100 border border-gray-200 text-gray-800 text-[10px] font-bold uppercase">
                                    {{ optional($trx->payment)->metode_bayar ?? '-' }}
                                </span>
                            </td>
                            <td class="p-3.5 text-gray-700 whitespace-nowrap">{{ optional(optional($trx->payment)->kasir)->name ?? '-' }}</td>
                            <td class="p-3.5 text-right font-black text-[#7A0C16] whitespace-nowrap">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 font-medium">
                                Tidak ada rincian transaksi dalam rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reports Table (Rekap Harian) -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/70 shadow-sm">
        <div class="px-5 py-4 border-b border-gray-200 bg-gray-50/70">
            <h3 class="font-bold text-xs text-gray-800 uppercase tracking-wider">Rekapitulasi Pendapatan Harian</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">Tanggal Penjualan</th>
                        <th class="p-4">Total Transaksi Harian</th>
                        <th class="p-4 text-right">Pendapatan Harian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reports as $report)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="p-4 font-bold text-gray-900">{{ \Carbon\Carbon::parse($report->tanggal)->format('d F Y') }}</td>
                            <td class="p-4 text-gray-700 font-medium">{{ $report->total_transaksi }} Transaksi</td>
                            <td class="p-4 text-right font-black text-[#7A0C16]">Rp {{ number_format($report->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-gray-500 font-medium">
                                Tidak ada data laporan penjualan dalam range tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
