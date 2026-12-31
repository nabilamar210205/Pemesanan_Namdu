<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Struk Pembayaran - {{ $order->kode_order }}</title>
    <style id="dynamic-page-size">
        @page {
            size: 58mm 160mm;
            margin: 0mm;
        }
    </style>
    <style>
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            background: #f1f5f9;
            color: #000;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .page-wrapper {
            max-width: 360px;
            margin: 14px auto 28px;
            padding: 0 10px;
        }
        .control-panel {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
        }
        .panel-title {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .panel-section {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 9px;
            margin-bottom: 9px;
            background: #f8fafc;
        }
        .panel-section-label {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }
        .printer-select {
            width: 100%;
            padding: 6px 8px;
            font-size: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #fff;
            margin-bottom: 7px;
        }
        .btn-row {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .btn {
            flex: 1;
            min-width: 120px;
            padding: 8px 10px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 7px;
            border: 1px solid transparent;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }
        .btn:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .btn-usb {
            background: #7A0C16;
            color: #fff;
        }
        .btn-usb-browser {
            background: #fff;
            color: #7A0C16;
            border-color: #7A0C16;
        }
        .btn-bt {
            background: #1d4ed8;
            color: #fff;
        }
        .btn-bt-ble {
            background: #0f766e;
            color: #fff;
        }
        .btn-close {
            width: 100%;
            background: #e2e8f0;
            color: #1e293b;
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }
        .status-box {
            display: none;
            margin-top: 8px;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            line-height: 1.4;
        }
        .status-box.ok {
            display: block;
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .status-box.err {
            display: block;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .status-box.info {
            display: block;
            background: #e0f2fe;
            color: #075985;
            border: 1px solid #7dd3fc;
        }
        .tip-note {
            margin-top: 7px;
            font-size: 10.5px;
            color: #475569;
            line-height: 1.35;
        }

        /* Pratinjau & Area Cetak Struk 58mm (Area Cetak Efektif Head Thermal = 48mm) */
        .receipt-paper {
            width: 58mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 3mm 4mm 4mm;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.12);
            font-family: 'Courier New', Courier, monospace;
            font-size: 10.5px;
            line-height: 1.32;
            color: #000000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: 700; }
        .header { margin-bottom: 5px; }
        .logo {
            display: block;
            width: 150px;
            height: auto;
            object-fit: contain;
            margin: 0 auto 6px;
            filter: grayscale(100%) contrast(220%);
        }
        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
        .item-row { margin-bottom: 4px; }
        .item-details {
            display: flex;
            justify-content: space-between;
            gap: 4px;
            word-break: break-word;
        }
        .item-meta {
            font-size: 9.5px;
            color: #000;
        }
        .footer {
            margin-top: 8px;
            font-size: 9.5px;
        }

        @media print {
            html, body {
                width: 58mm !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .page-wrapper {
                max-width: none !important;
                width: 58mm !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .receipt-paper {
                width: 48mm !important;
                max-width: 48mm !important;
                margin: 0 auto !important;
                padding: 1.5mm 1mm 2mm !important;
                box-shadow: none !important;
                font-family: 'Consolas', 'Courier New', monospace !important;
                font-size: 13.5px !important;
                font-weight: 700 !important;
                line-height: 1.38 !important;
                color: #000 !important;
            }
            .receipt-paper .logo {
                display: block !important;
                margin: 0 auto 5px !important;
                width: 40mm !important;
                height: auto !important;
                max-width: 100% !important;
                filter: grayscale(100%) contrast(250%) !important;
            }
            .receipt-paper .item-meta,
            .receipt-paper .footer {
                font-size: 12px !important;
                font-weight: 600 !important;
            }
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <!-- Panel Kontrol Cetak USB & Bluetooth (Tidak Ikut Tercetak) -->
    <div class="control-panel no-print">
        <div class="panel-title">
            <span>Cetak Struk Thermal 58mm</span>
            <span style="font-size: 11px; color: #64748b;">{{ $order->kode_order }}</span>
        </div>
        <div style="margin-bottom: 10px; font-size: 11px; display: flex; justify-content: space-between; align-items: center; gap: 8px;">
            <span id="savedPrinterBadge" style="color: #475569;">Pengaturan printer bawaan</span>
            <a href="{{ route('kasir.printer-settings') }}" style="color: #7A0C16; font-weight: 700; text-decoration: none;">Ubah Pengaturan</a>
        </div>

        <!-- Opsi 1: Printer USB -->
        <div class="panel-section">
            <div class="panel-section-label">1. Cetak via USB (Kabel)</div>
            @if(!empty($printers))
                <select id="usbPrinterSelect" class="printer-select">
                    @foreach($printers as $pName)
                        <option value="{{ $pName }}" {{ $pName === $defaultPrinter ? 'selected' : '' }}>{{ $pName }}</option>
                    @endforeach
                </select>
            @else
                <input type="text" id="usbPrinterSelect" class="printer-select" value="{{ $defaultPrinter ?? '58mm Series Printer' }}" placeholder="Nama Printer USB Windows">
            @endif
            <div class="btn-row">
                <button type="button" id="btnUsbRaw" class="btn btn-usb" onclick="printViaUsbRaw()">Cetak USB Langsung</button>
                <button type="button" class="btn btn-usb-browser" onclick="printViaBrowser()">Dialog Browser</button>
            </div>
        </div>

        <!-- Opsi 2: Printer Bluetooth -->
        <div class="panel-section">
            <div class="panel-section-label">2. Cetak via Bluetooth (Nirkabel)</div>
            <div class="btn-row">
                <button type="button" id="btnBtSerial" class="btn btn-bt" onclick="printViaBluetoothSerial()">Bluetooth (COM / SPP)</button>
                <button type="button" id="btnBtBle" class="btn btn-bt-ble" onclick="printViaBluetoothBle()">Bluetooth (BLE)</button>
            </div>
            <div class="tip-note">
                <b>COM / SPP:</b> untuk printer Bluetooth 58mm yang sudah dipasangkan di Windows (pilih port <i>Standard Serial over Bluetooth link</i>).<br>
                <b>BLE:</b> koneksi langsung tanpa port COM (printer Bluetooth Low Energy / Android).
            </div>
        </div>

        <button type="button" class="btn-close" onclick="window.close()">Tutup Halaman Struk</button>

        <div id="printStatus" class="status-box"></div>
        <div class="tip-note">
            Tips: Gunakan <b>Cetak USB Langsung</b> atau <b>Bluetooth</b> agar panjang kertas otomatis pas isi struk (tidak mengeluarkan kertas kosong panjang). Jika kertas tetap putih polos, pastikan sisi peka panas kertas thermal menghadap kepala cetak (tes gores kuku).
        </div>
    </div>

    <!-- Area Struk Thermal 58mm -->
    <div id="receiptPaper" class="receipt-paper">
        <div class="text-center header">
            <img src="{{ asset('logo_namdu_struk.png') }}" alt="Logo Namdu" class="logo">
            <span class="bold" style="font-size: 13px;">NAMDU COFFEE</span><br>
            <span>Jl. Veteran Blok Beringin No.14, RT.71/RW.8, Nagri Kaler, Kec. Purwakarta, Purwakarta 41115</span><br>
            <span>Telp: 0812-3456-7890</span>
        </div>

        <div class="divider"></div>

        <div>
            <span>Kode: {{ $order->kode_order }}</span><br>
            <span>Tgl : {{ $order->payment && $order->payment->waktu_transaksi ? $order->payment->waktu_transaksi->format('d/m/Y H:i') : $order->created_at->format('d/m/Y H:i') }} WIB</span><br>
            <span>Kasir: {{ $order->payment && $order->payment->kasir ? $order->payment->kasir->name : (auth()->check() ? auth()->user()->name : 'Kasir Namdu') }}</span><br>
            @if($order->tipe_pesanan === 'dine_in')
                <span>Tipe: Dine In - {{ $order->table ? $order->table->nomor_meja : 'Meja' }}</span><br>
                <span>Nama: {{ $order->nama_pemesan }}</span>
            @else
                <span>Tipe: Takeaway (POS Kasir)</span><br>
                <span>Nama: {{ $order->nama_pemesan ?: 'Pelanggan' }}</span>
            @endif
        </div>

        <div class="divider"></div>

        <div>
            @foreach($order->orderItems as $item)
                <div class="item-row">
                    <div class="item-details">
                        <span class="bold">{{ $item->menu->nama_menu }}</span>
                        <span>Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}</span>
                    </div>
                    <div class="item-meta">
                        {{ $item->qty }}x Rp {{ number_format($item->harga, 0, ',', '.') }}
                        @if($item->catatan)
                            <br><span style="font-style: italic;">Catatan: {{ $item->catatan }}</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="divider"></div>

        <div>
            @if($order->tipe_pesanan === 'delivery' && $order->delivery)
                @php $subtotal = $order->total_harga - $order->delivery->ongkir; @endphp
                <div class="item-details">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="item-details">
                    <span>Ongkir ({{ $order->delivery->jarak }} KM)</span>
                    <span>Rp {{ number_format($order->delivery->ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="divider" style="margin: 3px 0;"></div>
            @endif
            <div class="item-details bold" style="font-size: 12px;">
                <span>TOTAL AKHIR</span>
                <span>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
            </div>
            <div class="item-details">
                <span>Pembayaran</span>
                <span class="bold">{{ $order->payment ? strtoupper($order->payment->metode_bayar) : 'KASIR' }}</span>
            </div>
            @if($order->payment && $order->payment->nominal_diterima)
                <div class="item-details">
                    <span>{{ $order->payment->metode_bayar === 'tunai' ? 'Tunai Diterima' : 'Nominal Bayar' }}</span>
                    <span>Rp {{ number_format($order->payment->nominal_diterima, 0, ',', '.') }}</span>
                </div>
                @if($order->payment->metode_bayar === 'tunai')
                    <div class="item-details">
                        <span>Kembalian</span>
                        <span>Rp {{ number_format($order->payment->uang_kembalian, 0, ',', '.') }}</span>
                    </div>
                @endif
            @endif
            <div class="item-details">
                <span>Status</span>
                <span class="bold">{{ $order->payment && $order->payment->status_bayar === 'sudah_bayar' ? 'LUNAS' : 'BELUM BAYAR' }}</span>
            </div>
        </div>

        <div class="divider"></div>

        <div class="text-center footer">
            <span>Terima kasih atas kunjungan Anda!</span><br>
            <span>Namdu Coffee &amp; Eatery</span><br>
            <span>https://namducoffe.my.id/</span>
        </div>
    </div>
</div>

@php
    $receiptPayload = [
        'kode_order' => $order->kode_order,
        'tanggal' => ($order->payment && $order->payment->waktu_transaksi
            ? $order->payment->waktu_transaksi->format('d/m/Y H:i')
            : $order->created_at->format('d/m/Y H:i')) . ' WIB',
        'kasir' => $order->payment && $order->payment->kasir
            ? $order->payment->kasir->name
            : (auth()->check() ? auth()->user()->name : 'Kasir Namdu'),
        'tipe' => $order->tipe_pesanan === 'dine_in'
            ? ('Dine In - ' . ($order->table ? $order->table->nomor_meja : 'Meja'))
            : 'Takeaway (POS)',
        'pemesan' => $order->nama_pemesan ?: 'Pelanggan',
        'items' => $order->orderItems->map(fn ($i) => [
            'nama' => $i->menu ? $i->menu->nama_menu : 'Menu',
            'qty' => (int) $i->qty,
            'harga' => (float) $i->harga,
            'subtotal' => (float) ($i->harga * $i->qty),
            'catatan' => $i->catatan ?: '',
        ])->values(),
        'total_harga' => (float) $order->total_harga,
        'metode_bayar' => $order->payment ? strtolower($order->payment->metode_bayar) : 'kasir',
        'nominal_diterima' => $order->payment && $order->payment->nominal_diterima ? (float) $order->payment->nominal_diterima : null,
        'uang_kembalian' => $order->payment && $order->payment->uang_kembalian !== null ? (float) $order->payment->uang_kembalian : 0,
        'status_bayar' => $order->payment && $order->payment->status_bayar === 'sudah_bayar' ? 'LUNAS' : 'BELUM BAYAR',
        'logo_escpos_b64' => $logoEscPosBase64 ?? '',
    ];
@endphp

<script>
    const RECEIPT_DATA = @js($receiptPayload);
    const USB_PRINT_URL = @js(route('kasir.orders.print-usb', $order));
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Cache koneksi Bluetooth BLE agar cetak berikutnya langsung 1 klik
    let cachedBleChar = null;

    const IS_SILENT = new URLSearchParams(window.location.search).get('silent') === '1' && window.parent !== window;

    function showStatus(type, msg) {
        const box = document.getElementById('printStatus');
        box.className = 'status-box ' + type;
        box.textContent = msg;
        if (IS_SILENT) {
            try { window.parent.postMessage({ source: 'namdu-receipt', type, message: msg }, window.location.origin); } catch (_) {}
        }
    }

    // -------------------------------------------------------------------------
    // 1A. CETAK USB LANGSUNG (RAW ESC/POS VIA WINDOWS SPOOLER - ZERO BLANK PAPER)
    // -------------------------------------------------------------------------
    async function printViaUsbRaw() {
        const btn = document.getElementById('btnUsbRaw');
        const printerName = document.getElementById('usbPrinterSelect').value;
        if (!printerName) {
            showStatus('err', 'Silakan pilih nama printer USB terlebih dahulu.');
            return;
        }
        btn.disabled = true;
        showStatus('info', 'Mengirim data ESC/POS langsung ke printer USB "' + printerName + '"...');
        try {
            const resp = await fetch(USB_PRINT_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({ printer_name: printerName }),
            });
            const data = await resp.json();
            if (resp.ok && data.success) {
                showStatus('ok', data.message);
            } else {
                showStatus('err', data.message || 'Gagal mencetak ke printer USB.');
            }
        } catch (err) {
            showStatus('err', 'Koneksi gagal saat mencetak USB: ' + err.message);
        } finally {
            btn.disabled = false;
        }
    }

    // -------------------------------------------------------------------------
    // 1B. CETAK VIA DIALOG BROWSER (TINGGI KERTAS DINAMIS PAS ISI STRUK)
    // -------------------------------------------------------------------------
    function printViaBrowser() {
        const paper = document.getElementById('receiptPaper');
        let cfg = {};
        try { cfg = (JSON.parse(localStorage.getItem('namdu_kasir_printer_settings') || 'null')) || {}; } catch (_) {}
        const W = Math.min(120, Math.max(30, Number(cfg.paper_width_mm) || 58));
        const inner = Math.max(20, W - 10);
        const feed = (cfg.paper_feed_mm === undefined || cfg.paper_feed_mm === null || cfg.paper_feed_mm === '') ? 10 : Number(cfg.paper_feed_mm);
        const old = document.getElementById('user-paper-style'); if (old) old.remove();
        const css = document.createElement('style');
        css.id = 'user-paper-style';
        css.textContent = `@media print{html,body,.page-wrapper{width:${W}mm !important;margin:0 auto !important}.receipt-paper{width:${inner}mm !important;max-width:${inner}mm !important;margin:0 auto !important}}`;
        document.head.appendChild(css);
        paper.style.width = inner + 'mm';
        let hMm;
        if (cfg.paper_height_mode === 'fixed') {
            hMm = Math.max(30, Number(cfg.paper_height_mm) || 150);
        } else {
            hMm = Math.max(30, Math.ceil((paper.scrollHeight / 96) * 25.4) + feed);
        }
        hMm = Math.max(hMm, 140);
        document.getElementById('dynamic-page-size').textContent = `@page { size: ${W}mm ${hMm}mm; margin: 0mm !important; }`;
        showStatus('info', `Kertas ${W}mm x ${hMm}mm. Pastikan Margins = None & Scale = 100%.`);
        if (new URLSearchParams(window.location.search).get('autoprint') === '1' && window.opener) {
            window.addEventListener('afterprint', () => {
                setTimeout(() => { try { window.close(); } catch (_) {} }, 300);
            }, { once: true });
        }
        setTimeout(() => { window.print(); setTimeout(() => { paper.style.width = ''; }, 1500); }, 150);
    }
    // -------------------------------------------------------------------------
    // SHARED 32-COLUMN ESC/POS GENERATOR UNTUK BLUETOOTH (SPP & BLE)
    // -------------------------------------------------------------------------
    function formatRp(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function cleanAscii(str) {
        return String(str || '').replace(/[^\x20-\x7E]/g, '');
    }

    function wrapText(str, width = 32) {
        const clean = cleanAscii(str);
        const words = clean.split(/\s+/);
        const lines = [];
        let cur = '';
        for (const w of words) {
            if (!w) continue;
            if ((cur + (cur ? ' ' : '') + w).length <= width) {
                cur += (cur ? ' ' : '') + w;
            } else {
                if (cur) lines.push(cur);
                if (w.length > width) {
                    for (let i = 0; i < w.length; i += width) {
                        lines.push(w.slice(i, i + width));
                    }
                    cur = '';
                } else {
                    cur = w;
                }
            }
        }
        if (cur) lines.push(cur);
        return lines.join('\n') + '\n';
    }

    function formatPair(left, right, width = 32) {
        let l = cleanAscii(left);
        const r = cleanAscii(right);
        const maxL = Math.max(1, width - r.length - 1);
        if (l.length > maxL) l = l.slice(0, maxL);
        const spaces = Math.max(1, width - l.length - r.length);
        return l + ' '.repeat(spaces) + r + '\n';
    }

    function buildEscPosBytes() {
        const bytes = [];
        const pushBytes = (...arr) => bytes.push(...arr);
        const pushText = (txt) => {
            for (let i = 0; i < txt.length; i++) {
                bytes.push(txt.charCodeAt(i) & 0x7F);
            }
        };

        const DIV = '-'.repeat(32) + '\n';

        pushBytes(0x1B, 0x40);       // ESC @ (Init)
        pushBytes(0x1B, 0x61, 0x01); // Center
        if (RECEIPT_DATA.logo_escpos_b64) {
            const binStr = atob(RECEIPT_DATA.logo_escpos_b64);
            for (let i = 0; i < binStr.length; i++) {
                bytes.push(binStr.charCodeAt(i) & 0xFF);
            }
            pushText('\n');
        }
        pushBytes(0x1B, 0x45, 0x01); // Bold ON
        pushText('NAMDU COFFEE\n');
        pushBytes(0x1B, 0x45, 0x00); // Bold OFF
        pushText(wrapText('Jl. Veteran Blok Beringin No.14, Nagri Kaler, Purwakarta'));
        pushText('Telp: 0812-3456-7890\n');

        pushBytes(0x1B, 0x61, 0x00); // Left
        pushText(DIV);
        pushText(wrapText('Kode   : ' + RECEIPT_DATA.kode_order));
        pushText(wrapText('Tanggal: ' + RECEIPT_DATA.tanggal));
        pushText(wrapText('Kasir  : ' + RECEIPT_DATA.kasir));
        pushText(wrapText('Tipe   : ' + RECEIPT_DATA.tipe));
        pushText(wrapText('Pemesan: ' + RECEIPT_DATA.pemesan));
        pushText(DIV);

        for (const item of RECEIPT_DATA.items) {
            pushBytes(0x1B, 0x45, 0x01);
            pushText(wrapText(item.nama));
            pushBytes(0x1B, 0x45, 0x00);
            pushText(formatPair('  ' + item.qty + 'x ' + formatRp(item.harga), formatRp(item.subtotal)));
            if (item.catatan) {
                pushText(wrapText('  Catatan: ' + item.catatan));
            }
        }

        pushText(DIV);
        pushBytes(0x1B, 0x45, 0x01);
        pushText(formatPair('TOTAL AKHIR', formatRp(RECEIPT_DATA.total_harga)));
        pushBytes(0x1B, 0x45, 0x00);
        pushText(formatPair('Pembayaran', RECEIPT_DATA.metode_bayar.toUpperCase()));

        if (RECEIPT_DATA.nominal_diterima !== null) {
            const lbl = RECEIPT_DATA.metode_bayar === 'tunai' ? 'Tunai Diterima' : 'Nominal Bayar';
            pushText(formatPair(lbl, formatRp(RECEIPT_DATA.nominal_diterima)));
            if (RECEIPT_DATA.metode_bayar === 'tunai') {
                pushText(formatPair('Kembalian', formatRp(RECEIPT_DATA.uang_kembalian)));
            }
        }

        pushBytes(0x1B, 0x45, 0x01);
        pushText(formatPair('Status', RECEIPT_DATA.status_bayar));
        pushBytes(0x1B, 0x45, 0x00);
        pushText(DIV);

        pushBytes(0x1B, 0x61, 0x01); // Center
        pushText('Terima kasih atas kunjungan Anda\n');
        pushText('Namdu Coffee & Eatery\n');
        pushText('https://namducoffe.my.id/\n');
        pushBytes(0x1B, 0x64, 0x04); // Feed tepat 4 baris saja (anti kertas kosong!)
        pushBytes(0x1D, 0x56, 0x42, 0x00); // Partial cut (jika didukung)

        return new Uint8Array(bytes);
    }

    // -------------------------------------------------------------------------
    // 2A. CETAK BLUETOOTH CLASSIC SPP / SERIAL COM PORT (WEB SERIAL API)
    // -------------------------------------------------------------------------
    async function printViaBluetoothSerial() {
        if (!('serial' in navigator)) {
            showStatus('err', 'Browser ini tidak mendukung Web Serial API. Gunakan Google Chrome atau Microsoft Edge versi terbaru.');
            return;
        }
        const btn = document.getElementById('btnBtSerial');
        btn.disabled = true;
        let port = null;
        try {
            // Pakai port yang sudah pernah diizinkan (tanpa klik / tanpa popup)
            const granted = await navigator.serial.getPorts();
            if (granted.length > 0) {
                port = granted[0];
            } else if (IS_SILENT) {
                throw new Error('Printer Bluetooth belum dipasangkan. Buka Pengaturan Printer lalu klik Tes Cetak Bluetooth 1x.');
            } else {
                showStatus('info', 'Pilih port Bluetooth printer (Standard Serial over Bluetooth link COMx)...');
                port = await navigator.serial.requestPort();
            }
            await port.open({ baudRate: 9600 });

            const payload = buildEscPosBytes();
            const writer = port.writable.getWriter();
            try {
                // Kirim bertahap per 64 byte agar buffer printer thermal 58mm tidak penuh
                const chunkSize = 64;
                for (let offset = 0; offset < payload.length; offset += chunkSize) {
                    await writer.write(payload.slice(offset, offset + chunkSize));
                    await new Promise(r => setTimeout(r, 20));
                }
            } finally {
                writer.releaseLock();
            }
            showStatus('ok', 'Struk berhasil dicetak melalui Bluetooth Serial (COM) dengan panjang otomatis pas 58mm.');
        } catch (err) {
            if (err && err.name === 'NotFoundError') {
                showStatus('info', 'Pemilihan port Bluetooth dibatalkan.');
            } else {
                showStatus('err', 'Gagal cetak Bluetooth Serial (COM): ' + err.message + '. Pastikan printer Bluetooth menyala & port COM benar (Outgoing).');
            }
        } finally {
            if (port) {
                try { await port.close(); } catch (_) {}
            }
            btn.disabled = false;
        }
    }

    // -------------------------------------------------------------------------
    // 2B. CETAK BLUETOOTH LOW ENERGY (WEB BLUETOOTH API)
    // -------------------------------------------------------------------------
    const BLE_PRINTER_SERVICES = [
        '000018f0-0000-1000-8000-00805f9b34fb',
        'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
        '49535343-fe7d-4ae5-8fa9-9fafd205e455',
        '0000ffe0-0000-1000-8000-00805f9b34fb',
        '0000ff00-0000-1000-8000-00805f9b34fb',
        '0000ae30-0000-1000-8000-00805f9b34fb',
    ];

    async function connectBleServerWithWatch(device) {
        try {
            return await device.gatt.connect();
        } catch (firstErr) {
            // Di Android Chrome, objek getDevices() setelah pindah halaman sering memicu
            // "Bluetooth Device is no longer in range" sebelum watchAdvertisements() dipanggil.
            if (typeof device.watchAdvertisements === 'function') {
                await new Promise((resolve, reject) => {
                    const abortCtrl = new AbortController();
                    const timer = setTimeout(() => {
                        abortCtrl.abort();
                        device.removeEventListener('advertisementreceived', onAdv);
                        reject(firstErr);
                    }, 4500);
                    function onAdv() {
                        clearTimeout(timer);
                        abortCtrl.abort();
                        device.removeEventListener('advertisementreceived', onAdv);
                        resolve();
                    }
                    device.addEventListener('advertisementreceived', onAdv);
                    device.watchAdvertisements({ signal: abortCtrl.signal }).catch((wErr) => {
                        clearTimeout(timer);
                        device.removeEventListener('advertisementreceived', onAdv);
                        reject(wErr || firstErr);
                    });
                });
                return await device.gatt.connect();
            }
            throw firstErr;
        }
    }

    async function getBleWritableCharacteristic() {
        if (cachedBleChar && cachedBleChar.service.device.gatt.connected) {
            return cachedBleChar;
        }
        let device = null;
        if (navigator.bluetooth.getDevices) {
            try {
                const known = await navigator.bluetooth.getDevices();
                if (known.length > 0) {
                    let savedLabel = '';
                    try { savedLabel = (JSON.parse(localStorage.getItem('namdu_kasir_printer_settings') || 'null') || {}).bt_device_label || ''; } catch (_) {}
                    device = (savedLabel && known.find(d => d.name === savedLabel)) || known[0];
                }
            } catch (_) {}
        }
        if (!device) {
            if (IS_SILENT) {
                throw new Error('Printer Bluetooth BLE belum dipasangkan. Buka Pengaturan Printer lalu klik Tes Cetak Bluetooth 1x.');
            }
            device = await navigator.bluetooth.requestDevice({
                acceptAllDevices: true,
                optionalServices: BLE_PRINTER_SERVICES,
            });
        }
        const server = await connectBleServerWithWatch(device);
        for (const svcUuid of BLE_PRINTER_SERVICES) {
            try {
                const service = await server.getPrimaryService(svcUuid);
                const chars = await service.getCharacteristics();
                const writable = chars.find(c => c.properties.writeWithoutResponse || c.properties.write);
                if (writable) {
                    cachedBleChar = writable;
                    return writable;
                }
            } catch (_) {
                // Coba UUID layanan thermal berikutnya
            }
        }
        throw new Error('Karakteristik tulis ESC/POS tidak ditemukan pada perangkat Bluetooth ini. Coba gunakan tombol "Bluetooth (COM / SPP)".');
    }

    async function printViaBluetoothBle() {
        if (!('bluetooth' in navigator)) {
            showStatus('err', 'Browser ini tidak mendukung Web Bluetooth API. Gunakan Google Chrome atau Microsoft Edge.');
            return;
        }
        const btn = document.getElementById('btnBtBle');
        btn.disabled = true;
        let char = null;
        try {
            showStatus('info', 'Menghubungkan ke printer thermal Bluetooth (BLE)...');
            char = await getBleWritableCharacteristic();
            const payload = buildEscPosBytes();
            const mtu = 20;
            for (let offset = 0; offset < payload.length; offset += mtu) {
                const chunk = payload.slice(offset, offset + mtu);
                if (char.properties.writeWithoutResponse) {
                    await char.writeValueWithoutResponse(chunk);
                } else {
                    await char.writeValue(chunk);
                }
                await new Promise(r => setTimeout(r, 15));
            }
            await new Promise(r => setTimeout(r, 300));
            showStatus('ok', 'Struk berhasil dicetak via Bluetooth BLE (panjang otomatis pas 58mm).');
        } catch (err) {
            if (err && err.name === 'NotFoundError') {
                showStatus('info', 'Pemilihan perangkat Bluetooth dibatalkan.');
            } else {
                cachedBleChar = null;
                showStatus('err', 'Gagal cetak Bluetooth BLE: ' + err.message);
            }
        } finally {
            if (IS_SILENT && char && char.service && char.service.device && char.service.device.gatt && char.service.device.gatt.connected) {
                try { char.service.device.gatt.disconnect(); } catch (_) {}
                cachedBleChar = null;
            }
            btn.disabled = false;
        }
    }

    // -------------------------------------------------------------------------
    // MUAT PENGATURAN PRINTER KASIR & AUTO-PRINT (?autoprint=1)
    // -------------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        let settings = null;
        try {
            settings = JSON.parse(localStorage.getItem('namdu_kasir_printer_settings') || 'null');
        } catch (_) {}

        const badge = document.getElementById('savedPrinterBadge');
        if (settings) {
            if (settings.connection_type === 'usb') {
                const selectEl = document.getElementById('usbPrinterSelect');
                if (selectEl && settings.usb_printer_name) {
                    selectEl.value = settings.usb_printer_name;
                }
                if (badge) {
                    badge.textContent = settings.usb_mode === 'raw'
                        ? `Aktif: USB Langsung (${settings.usb_printer_name || 'Default'})`
                        : 'Aktif: USB / Dialog Browser 58mm';
                }
            } else if (settings.connection_type === 'bluetooth') {
                if (badge) {
                    const modeLabel = settings.bt_mode === 'ble' ? 'Bluetooth BLE' : 'Bluetooth COM/SPP';
                    badge.textContent = `Aktif: ${modeLabel}${settings.bt_device_label ? ' (' + settings.bt_device_label + ')' : ''}`;
                }
            }
        }

        const params = new URLSearchParams(window.location.search);
        if (params.get('autoprint') === '1') {
            const active = settings || { connection_type: 'usb', usb_mode: 'browser' };
            setTimeout(() => {
                if (active.connection_type === 'usb') {
                    if (active.usb_mode === 'raw') {
                        printViaUsbRaw();
                    } else {
                        printViaBrowser();
                    }
                } else if (active.connection_type === 'bluetooth') {
                    // Cetak otomatis memakai perangkat yang sudah dipasangkan di Pengaturan Printer
                    if (active.bt_mode === 'ble') {
                        printViaBluetoothBle();
                    } else {
                        printViaBluetoothSerial();
                    }
                }
            }, 300);
        }
    });
</script>
</body>
</html>
