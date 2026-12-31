@extends('layouts.namdu')

@section('header_title', 'Riwayat Perubahan Stok Bahan Baku')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Filter -->
    <div class="glass-panel p-4 rounded-2xl border border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.ingredients.logs') }}" class="flex flex-wrap items-center gap-3 flex-grow">
            <select name="ingredient_id" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7A0C16]">
                <option value="">-- Semua Bahan Baku --</option>
                @foreach($ingredients as $ing)
                    <option value="{{ $ing->id }}" {{ $ingredientId == $ing->id ? 'selected' : '' }}>
                        {{ $ing->nama_bahan }} ({{ $ing->kode_bahan }})
                    </option>
                @endforeach
            </select>

            <select name="tipe" onchange="this.form.submit()" class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#7A0C16]">
                <option value="">-- Semua Tipe Log --</option>
                <option value="masuk" {{ $tipe === 'masuk' ? 'selected' : '' }}>Stok Masuk / Restock</option>
                <option value="keluar" {{ $tipe === 'keluar' ? 'selected' : '' }}>Stok Keluar (Pesanan)</option>
            </select>

            @if($ingredientId || $tipe)
                <a href="{{ route('admin.ingredients.logs') }}" class="text-xs text-gray-500 hover:text-[#7A0C16] underline">Reset Filter</a>
            @endif
        </form>

        <a href="{{ route('admin.ingredients.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-sm font-medium transition flex items-center space-x-2">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Kembali ke Stok Bahan</span>
        </a>
    </div>

    <!-- Logs Table -->
    <div class="glass-panel rounded-2xl border border-gray-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500 font-semibold border-b border-gray-100">
                    <tr>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4">Bahan Baku</th>
                        <th class="py-3.5 px-4 text-center">Tipe</th>
                        <th class="py-3.5 px-4 text-right">Jumlah Log</th>
                        <th class="py-3.5 px-4 text-right">Stok Sebelum → Sesudah</th>
                        <th class="py-3.5 px-4">Keterangan</th>
                        <th class="py-3.5 px-4">Petugas / Sistem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/60 transition">
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-gray-500">
                                {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-gray-900 block">{{ $log->ingredient ? $log->ingredient->nama_bahan : 'Bahan Dihapus' }}</span>
                                <span class="text-xs text-gray-400 font-mono">{{ $log->ingredient ? $log->ingredient->kode_bahan : '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($log->tipe === 'masuk')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                        + Masuk / Restock
                                    </span>
                                @elseif($log->tipe === 'keluar')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                        - Otomatis Pesanan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        ~ Penyesuaian
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-bold text-gray-900">
                                {{ $log->tipe === 'masuk' ? '+' : '-' }}{{ (float)$log->jumlah == floor($log->jumlah) ? number_format($log->jumlah, 0, ',', '.') : number_format($log->jumlah, 2, ',', '.') }} {{ $log->ingredient ? $log->ingredient->satuan : '' }}
                            </td>
                            <td class="py-3.5 px-4 text-right text-xs font-mono text-gray-600">
                                {{ number_format($log->stok_sebelum, 0, ',', '.') }} → <span class="font-bold text-gray-900">{{ number_format($log->stok_sesudah, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-700">
                                {{ $log->keterangan }}
                                @if($log->order)
                                    <a href="{{ route('admin.orders.index', ['status' => $log->order->status_order]) }}" class="block text-indigo-600 font-semibold hover:underline mt-0.5">
                                        Kode Order: {{ $log->order->kode_order }}
                                    </a>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-500">
                                {{ $log->user ? $log->user->name : 'Sistem Otomatis' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">
                                Belum ada catatan riwayat perubahan stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
