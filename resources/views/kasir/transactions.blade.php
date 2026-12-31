@extends('layouts.namdu')

@section('header_title', 'Riwayat Transaksi Harian')

@section('content')
<div class="space-y-6">
    <!-- Filter Bar -->
    <div class="glass-panel rounded-2xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('kasir.transactions') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Pilih Tanggal</label>
                <input type="date" name="date" value="{{ $date }}" 
                       class="bg-white border border-gray-300 rounded-xl px-4 py-2 text-sm text-gray-900 focus:border-[#7A0C16] focus:ring-0 shadow-sm">
            </div>
            <div class="self-end">
                <button type="submit" class="px-5 py-2.5 bg-[#7A0C16] text-white font-bold text-xs rounded-xl hover:bg-[#5C060E] transition shadow-sm">
                    Filter Tanggal
                </button>
            </div>
        </form>

        <!-- Brief stats -->
        <div class="flex items-center space-x-6 text-sm">
            <div class="text-right">
                <span class="text-xs text-gray-500 font-medium block">Total Pendapatan (Lunas)</span>
                <strong class="text-lg font-black text-[#7A0C16]">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</strong>
            </div>
            <div class="text-right border-l border-gray-200 pl-6">
                <span class="text-xs text-gray-500 font-medium block">Total Transaksi</span>
                <strong class="text-lg font-black text-gray-900">{{ $total_transaksi }}</strong>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="glass-panel rounded-2xl overflow-hidden border border-gray-200/80 shadow-sm">
        <div class="p-5 border-b border-gray-200/80 flex items-center justify-between bg-gray-50/50">
            <h3 class="font-bold text-sm text-gray-900">Daftar Transaksi Tanggal: {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-700 font-bold uppercase tracking-wider bg-gray-100/70">
                        <th class="p-4">Kode Order</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Meja / Penerima</th>
                        <th class="p-4">Metode Bayar</th>
                        <th class="p-4">Status Bayar</th>
                        <th class="p-4 text-right">Total Harga</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-800">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="p-4 font-bold text-gray-900">{{ $order->kode_order }}</td>
                            <td class="p-4 text-gray-600">{{ $order->created_at->format('H:i:s') }}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold capitalize 
                                    {{ $order->tipe_pesanan === 'dine_in' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                    {{ str_replace('_', ' ', $order->tipe_pesanan) }}
                                </span>
                            </td>
                            <td class="p-4 text-gray-700 font-medium">
                                @if($order->tipe_pesanan === 'dine_in')
                                    {{ $order->table ? $order->table->nomor_meja : 'Meja' }}
                                    <span class="block text-[11px] text-gray-500">{{ $order->nama_pemesan ?? 'Pelanggan' }}</span>
                                @else
                                    Takeaway
                                    <span class="block text-[11px] text-gray-500">{{ $order->nama_pemesan ?? 'Konsumen POS' }}</span>
                                @endif
                            </td>
                            <td class="p-4 text-gray-700 uppercase font-medium">{{ optional($order->payment)->metode_bayar ?? '-' }}</td>
                            <td class="p-4">
                                @php $isPaid = optional($order->payment)->status_bayar === 'sudah_bayar'; @endphp
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold border {{ $isPaid ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    {{ $isPaid ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </td>
                            <td class="p-4 text-right font-black text-gray-900">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td class="p-4 text-center">
                                <button type="button"
                                        onclick="printTransactionReceipt({{ $order->id }}, @js($order->kode_order))"
                                        class="inline-block px-3 py-1.5 bg-gray-100 border border-gray-300 hover:bg-[#7A0C16] hover:text-white rounded-lg text-[10px] font-bold transition text-gray-800 shadow-xs cursor-pointer">
                                    Cetak Struk
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-gray-500 text-xs">
                                Tidak ada transaksi pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
async function printTransactionReceipt(orderId, kodeOrder) {
    let settings = null;
    try {
        settings = JSON.parse(localStorage.getItem('namdu_kasir_printer_settings') || 'null');
    } catch (_) {}
    if (!settings) {
        settings = { connection_type: 'usb', usb_mode: 'browser', usb_printer_name: '58mm Series Printer' };
    }

    if (settings.connection_type === 'usb' && settings.usb_mode === 'raw' && settings.usb_printer_name) {
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const resp = await fetch(`/kasir/orders/${orderId}/print-usb`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ printer_name: settings.usb_printer_name }),
            });
            const data = await resp.json();
            if (!resp.ok || !data.success) {
                alert('Gagal mencetak struk ' + (kodeOrder || '') + ': ' + (data.message || 'Periksa koneksi printer.'));
            }
        } catch (err) {
            alert('Gagal mencetak struk: ' + err.message);
        }
        return;
    }

    document.querySelectorAll('.silent-receipt-frame').forEach(el => el.remove());
    if (settings.connection_type === 'usb' && settings.usb_mode !== 'raw') {
        const w = window.open(`/kasir/orders/${orderId}/receipt?autoprint=1`, 'namdu_receipt_print', 'width=360,height=560');
        if (!w) {
            alert('Pop-up cetak diblokir browser. Izinkan pop-up untuk namducoffe.my.id di address bar Chrome.');
        }
        return;
    }

    const wrap = document.createElement('div');
    wrap.className = 'silent-receipt-frame';
    wrap.setAttribute('aria-hidden', 'true');
    wrap.style.cssText = 'position:fixed;right:0;bottom:0;width:1px;height:1px;overflow:hidden;pointer-events:none;';
    const frame = document.createElement('iframe');
    frame.allow = 'bluetooth; serial';
    frame.src = `/kasir/orders/${orderId}/receipt?autoprint=1&silent=1`;
    frame.style.cssText = 'width:100%;height:100%;border:0;';
    wrap.appendChild(frame);
    document.body.appendChild(wrap);
    setTimeout(() => wrap.remove(), 120000);
}
</script>
@endsection

