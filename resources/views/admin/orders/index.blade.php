@extends('layouts.namdu')

@section('header_title', 'Kelola & Oversight Pesanan')

@section('content')
<div class="space-y-6">
    <!-- Filter status bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
            <a href="{{ route('admin.orders.index') }}" 
               class="px-4 py-2 rounded-xl transition {{ !$status ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                Semua Pesanan
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'menunggu_konfirmasi']) }}" 
               class="px-4 py-2 rounded-xl transition {{ $status === 'menunggu_konfirmasi' ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                Menunggu Konfirmasi
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'diproses']) }}" 
               class="px-4 py-2 rounded-xl transition {{ $status === 'diproses' ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                Diproses
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'siap_diambil']) }}" 
               class="px-4 py-2 rounded-xl transition {{ $status === 'siap_diambil' ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                Siap Diambil
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'selesai']) }}" 
               class="px-4 py-2 rounded-xl transition {{ $status === 'selesai' ? 'bg-[#7A0C16] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                Selesai
            </a>
        </div>
        <span class="text-xs text-gray-700 bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-xl font-bold">
            Total: {{ $orders->count() }} Data
        </span>
    </div>

    <!-- Orders list table -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/70 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-50">
                        <th class="p-4">Kode Order</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Detail Lokasi/Customer</th>
                        <th class="p-4">Daftar Menu</th>
                        <th class="p-4">Bayar</th>
                        <th class="p-4 text-right">Total</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="p-4 font-bold text-gray-900">{{ $order->kode_order }}</td>
                            <td class="p-4 text-gray-600 font-medium">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="p-4 capitalize font-semibold text-gray-700">{{ str_replace('_', ' ', $order->tipe_pesanan) }}</td>
                            <td class="p-4 text-gray-700 font-medium">
                                @if($order->tipe_pesanan === 'dine_in')
                                    Meja {{ $order->table ? $order->table->nomor_meja : 'N/A' }}
                                @else
                                    {{ $order->delivery ? $order->delivery->nama_penerima : $order->nama_pemesan }}
                                @endif
                            </td>
                            <td class="p-4 text-gray-700 max-w-[200px] truncate font-medium">
                                @foreach($order->orderItems as $item)
                                    {{ $item->menu->nama_menu }} (x{{ $item->qty }}){{ !$loop->last ? ', ' : '' }}
                                @endforeach
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded text-[10px] font-bold 
                                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                                    {{ $order->payment->status_bayar === 'sudah_bayar' ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </td>
                            <td class="p-4 text-right font-black text-[#7A0C16]">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 bg-rose-50 border border-rose-200 hover:bg-rose-600 text-rose-700 hover:text-white rounded-lg text-[10px] font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-500 font-medium">
                                Tidak ada data pesanan dalam kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
