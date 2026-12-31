<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan Namdu Coffee</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 20px;
            color: #111;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary-box {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            padding: 4px 0;
        }
        .bold {
            font-weight: bold;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        .report-table tr:nth-child(even) {
            background-color: #fcfcfc;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h2>LAPORAN PENJUALAN HARIAN</h2>
        <p class="bold">Namdu Coffee & Eatery</p>
        <p>Rentang Tanggal: {{ $startDate ?? 'Semua' }} s/d {{ $endDate ?? 'Semua' }}</p>
    </div>

    <!-- Summary Box -->
    <div class="summary-box">
        <table>
            <tr>
                <td class="bold" style="width: 250px;">Total Transaksi Sukses:</td>
                <td>{{ $total_transaksi }} Transaksi</td>
            </tr>
            <tr>
                <td class="bold">Total Pendapatan Bersih:</td>
                <td class="bold" style="color: #2e7d32; font-size: 14px;">Rp {{ number_format($total_pendapatan, 2, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">Rincian Metode Pembayaran:</td>
                <td>
                    @php
                        $tunai = $paymentBreakdown->get('tunai', ['jumlah' => 0, 'total' => 0]);
                        $qris = $paymentBreakdown->get('qris', ['jumlah' => 0, 'total' => 0]);
                        $debit = $paymentBreakdown->get('debit', ['jumlah' => 0, 'total' => 0]);
                    @endphp
                    Tunai: {{ $tunai['jumlah'] }}x (Rp {{ number_format($tunai['total'], 0, ',', '.') }}) |
                    QRIS: {{ $qris['jumlah'] }}x (Rp {{ number_format($qris['total'], 0, ',', '.') }}) |
                    Debit: {{ $debit['jumlah'] }}x (Rp {{ number_format($debit['total'], 0, ',', '.') }}) |
                    <span class="bold">Total Semua Metode: {{ $total_transaksi }}x (Rp {{ number_format($total_pendapatan, 0, ',', '.') }})</span>
                </td>
            </tr>
            <tr>
                <td>Tanggal Cetak Laporan:</td>
                <td>{{ date('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <!-- Detailed Transactions -->
    <h3 style="margin: 15px 0 6px; font-size: 12px; text-transform: uppercase;">Rincian Transaksi Penjualan</h3>
    <table class="report-table">
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Tanggal & Waktu</th>
                <th>Meja / Pemesan</th>
                <th>Rincian Menu</th>
                <th>Metode</th>
                <th>Kasir</th>
                <th class="text-right">Total (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
                <tr>
                    <td class="bold">{{ $trx->kode_order }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->table ? $trx->table->nomor_meja : 'Takeaway' }} - {{ $trx->nama_pemesan ?? 'Pelanggan' }}</td>
                    <td>
                        @foreach($trx->orderItems as $item)
                            {{ optional($item->menu)->nama_menu ?? 'Menu' }} (x{{ $item->qty }})@if(!$loop->last), @endif
                        @endforeach
                    </td>
                    <td style="text-transform: uppercase;">{{ optional($trx->payment)->metode_bayar ?? '-' }}</td>
                    <td>{{ optional(optional($trx->payment)->kasir)->name ?? '-' }}</td>
                    <td class="text-right bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">Tidak ada transaksi pada rentang tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Table Details (Daily Summary) -->
    <h3 style="margin: 20px 0 6px; font-size: 12px; text-transform: uppercase;">Rekapitulasi Harian</h3>
    <table class="report-table">
        <thead>
            <tr>
                <th>Tanggal Penjualan</th>
                <th style="width: 150px; text-align: center;">Jumlah Transaksi</th>
                <th style="text-align: right;">Total Pendapatan (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
                <tr>
                    <td class="bold">{{ \Carbon\Carbon::parse($report->tanggal)->format('d F Y') }}</td>
                    <td style="text-align: center;">{{ $report->total_transaksi }}</td>
                    <td class="text-right bold">Rp {{ number_format($report->total_pendapatan, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #999;">Tidak ada data penjualan dalam rentang tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan Penjualan ini digenerate secara otomatis oleh Sistem Pemesanan Real-Time Namdu Coffee.</p>
    </div>

</body>
</html>
