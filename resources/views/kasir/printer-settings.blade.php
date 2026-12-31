@extends('layouts.namdu')

@section('header_title', 'Pengaturan Printer Thermal')

@section('content')
<div class="max-w-3xl mx-auto space-y-6" x-data="printerSettingsApp()" x-init="init()">

    <!-- Ringkasan Status Aktif -->
    <div class="glass-panel rounded-2xl p-5 border border-gray-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="p-3.5 rounded-2xl" :class="settings.auto_print ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="text-sm font-black text-gray-900">Status Printer Kasir</h3>
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full uppercase"
                          :class="settings.auto_print ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200'"
                          x-text="settings.auto_print ? 'Auto-Print Aktif' : 'Auto-Print Nonaktif'"></span>
                </div>
                <p class="text-xs text-gray-600 mt-1" x-text="summaryText()"></p>
            </div>
        </div>
        <div class="text-[11px] text-gray-500 bg-gray-50 border border-gray-200 px-3 py-2 rounded-xl flex-shrink-0">
            Disimpan per perangkat / browser kasir
        </div>
    </div>

    <!-- Alert Status Operasi -->
    <div x-show="feedback.message" x-cloak
         class="p-4 rounded-xl text-xs font-semibold border shadow-sm flex items-start justify-between gap-3"
         :class="{
            'bg-emerald-50 border-emerald-200 text-emerald-800': feedback.type === 'ok',
            'bg-red-50 border-red-200 text-red-800': feedback.type === 'err',
            'bg-blue-50 border-blue-200 text-blue-800': feedback.type === 'info'
         }">
        <span x-text="feedback.message"></span>
        <button type="button" @click="feedback.message = ''" class="font-bold opacity-70 hover:opacity-100">&times;</button>
    </div>

    <!-- Card Pengaturan Utama -->
    <div class="glass-panel rounded-2xl p-6 border border-gray-200/80 shadow-sm space-y-6">

        <!-- 1. Toggle Auto-Print -->
        <div class="flex items-start justify-between gap-4 pb-5 border-b border-gray-200">
            <div>
                <h4 class="font-bold text-sm text-gray-900">Cetak Struk Otomatis Saat Pembayaran Lunas</h4>
                <p class="text-xs text-gray-500 mt-1">
                    Jika diaktifkan, setiap kali kasir menekan <strong>Konfirmasi Pembayaran</strong> (pesanan QR) atau menyelesaikan transaksi di <strong>POS</strong>, struk 58mm otomatis dicetak ke printer yang dipilih di bawah ini.
                </p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer flex-shrink-0 mt-0.5">
                <input type="checkbox" x-model="settings.auto_print" class="sr-only peer">
                <div class="w-12 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:bg-[#7A0C16] transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-6 shadow-inner"></div>
            </label>
        </div>

        <!-- 2. Pilihan Tipe Koneksi -->
        <div class="space-y-3">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Pilih Koneksi Printer Thermal (58mm)</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Card USB -->
                <button type="button" @click="settings.connection_type = 'usb'"
                        class="text-left p-4 rounded-2xl border-2 transition space-y-1.5"
                        :class="settings.connection_type === 'usb' ? 'border-[#7A0C16] bg-red-50/40 shadow-sm' : 'border-gray-200 bg-white hover:border-gray-300'">
                    <div class="flex items-center justify-between">
                        <span class="font-black text-sm text-gray-900">USB (Kabel)</span>
                        <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                              :class="settings.connection_type === 'usb' ? 'border-[#7A0C16]' : 'border-gray-300'">
                            <span class="w-2 h-2 rounded-full bg-[#7A0C16]" x-show="settings.connection_type === 'usb'"></span>
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-500">Printer thermal yang terhubung dengan kabel USB ke komputer kasir.</p>
                </button>

                <!-- Card Bluetooth -->
                <button type="button" @click="settings.connection_type = 'bluetooth'"
                        class="text-left p-4 rounded-2xl border-2 transition space-y-1.5"
                        :class="settings.connection_type === 'bluetooth' ? 'border-blue-600 bg-blue-50/40 shadow-sm' : 'border-gray-200 bg-white hover:border-gray-300'">
                    <div class="flex items-center justify-between">
                        <span class="font-black text-sm text-gray-900">Bluetooth (Nirkabel)</span>
                        <span class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                              :class="settings.connection_type === 'bluetooth' ? 'border-blue-600' : 'border-gray-300'">
                            <span class="w-2 h-2 rounded-full bg-blue-600" x-show="settings.connection_type === 'bluetooth'"></span>
                        </span>
                    </div>
                    <p class="text-[11px] text-gray-500">Printer thermal nirkabel via COM/SPP (Windows) atau BLE (Chrome/Edge/Android).</p>
                </button>
            </div>
        </div>

        <!-- 3A. Detail Konfigurasi USB -->
        <div x-show="settings.connection_type === 'usb'" x-cloak class="p-4 rounded-2xl bg-gray-50 border border-gray-200 space-y-4">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-700">Metode Cetak USB</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start space-x-2.5 p-3 rounded-xl bg-white border cursor-pointer"
                           :class="settings.usb_mode === 'raw' ? 'border-[#7A0C16]' : 'border-gray-200'">
                        <input type="radio" value="raw" x-model="settings.usb_mode" class="mt-0.5 text-[#7A0C16] focus:ring-[#7A0C16]">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Cetak USB Langsung (RAW)</span>
                            <span class="block text-[10px] text-gray-500">Cetak senyap otomatis tanpa popup dialog (khusus server lokal Windows).</span>
                        </div>
                    </label>
                    <label class="flex items-start space-x-2.5 p-3 rounded-xl bg-white border cursor-pointer"
                           :class="settings.usb_mode === 'browser' ? 'border-[#7A0C16]' : 'border-gray-200'">
                        <input type="radio" value="browser" x-model="settings.usb_mode" class="mt-0.5 text-[#7A0C16] focus:ring-[#7A0C16]">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Dialog Browser (58mm)</span>
                            <span class="block text-[10px] text-gray-500">Membuka dialog cetak browser. Cocok untuk hosting VPS Linux &amp; lintas OS.</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="space-y-1.5" x-show="settings.usb_mode === 'raw'">
                <label for="usbPrinterName" class="block text-xs font-bold text-gray-700">Pilih Nama Printer USB Terpasang</label>
                @if(!empty($printers))
                    <select id="usbPrinterName" data-no-select2 x-model="settings.usb_printer_name"
                            class="w-full bg-white border border-gray-300 rounded-xl px-3 py-2.5 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-[#7A0C16]">
                        @foreach($printers as $pName)
                            <option value="{{ $pName }}">{{ $pName }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" id="usbPrinterName" x-model="settings.usb_printer_name"
                           placeholder="Contoh: 58mm Series Printer"
                           class="w-full bg-white border border-gray-300 rounded-xl px-3 py-2.5 text-xs text-gray-900 focus:border-[#7A0C16] focus:ring-[#7A0C16]">
                @endif
            </div>

            @if(!$isWindows)
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px]">
                    <strong>Catatan Server Linux/VPS:</strong> Mode <em>Cetak USB Langsung (RAW)</em> hanya tersedia saat server berjalan di Windows. Pada hosting VPS Linux, gunakan <strong>Dialog Browser (58mm)</strong> atau koneksi <strong>Bluetooth</strong>.
                </div>
            @endif
        </div>

        <!-- 3B. Detail Konfigurasi Bluetooth -->
        <div x-show="settings.connection_type === 'bluetooth'" x-cloak class="p-4 rounded-2xl bg-blue-50/50 border border-blue-200 space-y-4">
            <div class="space-y-2">
                <label class="block text-xs font-bold text-gray-700">Mode Bluetooth</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-start space-x-2.5 p-3 rounded-xl bg-white border cursor-pointer"
                           :class="settings.bt_mode === 'serial' ? 'border-blue-600' : 'border-gray-200'">
                        <input type="radio" value="serial" x-model="settings.bt_mode" class="mt-0.5 text-blue-600 focus:ring-blue-600">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Bluetooth (COM / SPP)</span>
                            <span class="block text-[10px] text-gray-500">Untuk printer Bluetooth 58mm yang sudah dipasangkan di Windows (port COM).</span>
                        </div>
                    </label>
                    <label class="flex items-start space-x-2.5 p-3 rounded-xl bg-white border cursor-pointer"
                           :class="settings.bt_mode === 'ble' ? 'border-blue-600' : 'border-gray-200'">
                        <input type="radio" value="ble" x-model="settings.bt_mode" class="mt-0.5 text-blue-600 focus:ring-blue-600">
                        <div>
                            <span class="block text-xs font-bold text-gray-900">Bluetooth (BLE)</span>
                            <span class="block text-[10px] text-gray-500">Koneksi langsung tanpa port COM (Chrome/Edge di laptop atau Android).</span>
                        </div>
                    </label>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="btDeviceLabel" class="block text-xs font-bold text-gray-700">Label / Nama Printer Bluetooth</label>
                <input type="text" id="btDeviceLabel" x-model="settings.bt_device_label"
                       placeholder="Contoh: RPP02N (COM4) / Printer Kasir 1"
                       class="w-full bg-white border border-gray-300 rounded-xl px-3 py-2.5 text-xs text-gray-900 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="p-3 rounded-xl bg-white border border-blue-200 text-gray-600 text-[11px] space-y-1">
                <div><strong>Syarat Bluetooth di Browser:</strong> Gunakan <strong>Google Chrome / Microsoft Edge</strong> melalui <code>https://</code> atau <code>http://localhost</code> / <code>127.0.0.1</code>.</div>
                <div>Saat auto-print berjalan, browser kadang meminta konfirmasi izin akses perangkat Bluetooth sekali per tab.</div>
            </div>
        </div>

        <!-- 3b. Ukuran Kertas (diatur manual oleh kasir) -->
        <div class="rounded-2xl border border-gray-200 bg-gray-50/60 p-4 space-y-3">
            <h3 class="text-xs font-bold text-gray-900">Ukuran Kertas (Cetak Dialog Browser)</h3>
            <p class="text-[11px] text-gray-500">Atur sendiri sesuai gulungan kertas printer Anda. Berlaku untuk Tes Cetak dan struk otomatis lewat Dialog Browser.</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Lebar kertas</label>
                    <select data-no-select2 x-model="settings.paper_width_preset" @change="if(settings.paper_width_preset!=='custom') settings.paper_width_mm = parseInt(settings.paper_width_preset)"
                            class="w-full rounded-lg border-gray-300 text-xs">
                        <option value="58">58 mm</option>
                        <option value="57">57 mm</option>
                        <option value="80">80 mm</option>
                        <option value="76">76 mm</option>
                        <option value="custom">Kustom...</option>
                    </select>
                    <input type="number" min="30" max="120" x-show="settings.paper_width_preset==='custom'" x-model.number="settings.paper_width_mm"
                           class="mt-2 w-full rounded-lg border-gray-300 text-xs" placeholder="Lebar (mm)">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Tinggi kertas</label>
                    <select data-no-select2 x-model="settings.paper_height_mode" class="w-full rounded-lg border-gray-300 text-xs">
                        <option value="content">Ikuti panjang isi struk</option>
                        <option value="fixed">Tetap (potong per halaman)</option>
                    </select>
                    <input type="number" min="30" max="1000" x-show="settings.paper_height_mode==='fixed'" x-model.number="settings.paper_height_mm"
                           class="mt-2 w-full rounded-lg border-gray-300 text-xs" placeholder="Tinggi (mm)">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Ruang sobek bawah (mm)</label>
                    <input type="number" min="0" max="60" x-model.number="settings.paper_feed_mm" class="w-full rounded-lg border-gray-300 text-xs">
                </div>
            </div>
            <p class="text-[11px] text-gray-500">Kertas selalu <b>portrait</b>. Di dialog cetak pilih Margins = None, Scale = 100%.</p>
        </div>

        <!-- 4. Tombol Aksi -->
        <div class="pt-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
            <button type="button" @click="resetSettings()"
                    class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 transition">
                Reset Default
            </button>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="testPrint()" :disabled="testing"
                        class="px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold rounded-xl border border-amber-200 transition disabled:opacity-60">
                    <span x-show="!testing">Tes Cetak Struk</span>
                    <span x-show="testing" x-cloak>Mengirim...</span>
                </button>
                <button type="button" @click="saveSettings()"
                        class="px-5 py-2.5 bg-[#7A0C16] hover:bg-[#5E0911] text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const PRINTER_SETTINGS_KEY = 'namdu_kasir_printer_settings';
const DEFAULT_PRINTER_NAME = @js($defaultPrinter ?? '58mm Series Printer');
const IS_WINDOWS_SERVER = @js($isWindows ?? false);
const TEST_USB_URL = @js(route('kasir.printer-settings.test-usb'));
const LOGO_ESCPOS_B64 = @js($logoEscPosBase64 ?? '');
const CSRF_TOKEN_PS = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const BLE_SERVICES_PS = [
    '000018f0-0000-1000-8000-00805f9b34fb',
    'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
    '49535343-fe7d-4ae5-8fa9-9fafd205e455',
    '0000ffe0-0000-1000-8000-00805f9b34fb',
    '0000ff00-0000-1000-8000-00805f9b34fb',
    '0000ae30-0000-1000-8000-00805f9b34fb',
];

function printerSettingsApp() {
    return {
        settings: {
            auto_print: true,
            connection_type: 'usb',
            usb_mode: IS_WINDOWS_SERVER ? 'raw' : 'browser',
            usb_printer_name: DEFAULT_PRINTER_NAME,
            bt_mode: 'serial',
            bt_device_label: '',
            paper_width_preset: '58', paper_width_mm: 58, paper_height_mode: 'content', paper_height_mm: 150, paper_feed_mm: 10,
        },
        testing: false,
        feedback: { type: '', message: '' },

        init() {
            try {
                const saved = JSON.parse(localStorage.getItem(PRINTER_SETTINGS_KEY) || 'null');
                if (saved && typeof saved === 'object') {
                    this.settings = Object.assign({}, this.settings, saved);
                }
            } catch (_) {}
        },

        summaryText() {
            if (this.settings.connection_type === 'usb') {
                if (this.settings.usb_mode === 'raw') {
                    return `USB Langsung (RAW ESC/POS) — ${this.settings.usb_printer_name || 'Belum dipilih'}`;
                }
                return 'USB / Sistem — Dialog Browser 58mm';
            }
            const modeLabel = this.settings.bt_mode === 'ble' ? 'Bluetooth BLE' : 'Bluetooth COM / SPP';
            const devLabel = this.settings.bt_device_label ? ` — ${this.settings.bt_device_label}` : '';
            return `${modeLabel}${devLabel}`;
        },

        saveSettings() {
            localStorage.setItem(PRINTER_SETTINGS_KEY, JSON.stringify(this.settings));
            this.feedback = {
                type: 'ok',
                message: 'Pengaturan printer berhasil disimpan! ' + (this.settings.auto_print
                    ? 'Struk akan dicetak otomatis setelah pembayaran selesai.'
                    : 'Auto-print dinonaktifkan (cetak manual).')
            };
        },

        resetSettings() {
            this.settings = {
                auto_print: true,
                connection_type: 'usb',
                usb_mode: IS_WINDOWS_SERVER ? 'raw' : 'browser',
                usb_printer_name: DEFAULT_PRINTER_NAME,
                bt_mode: 'serial',
                bt_device_label: '',
            paper_width_preset: '58', paper_width_mm: 58, paper_height_mode: 'content', paper_height_mm: 150, paper_feed_mm: 10,
            };
            localStorage.removeItem(PRINTER_SETTINGS_KEY);
            this.feedback = { type: 'info', message: 'Pengaturan dikembalikan ke bawaan.' };
        },

        buildTestBytes() {
            const bytes = [];
            const pushText = (t) => { for (let i = 0; i < t.length; i++) bytes.push(t.charCodeAt(i) & 0x7F); };
            bytes.push(0x1B, 0x40, 0x1B, 0x61, 0x01);
            if (LOGO_ESCPOS_B64) {
                const bin = atob(LOGO_ESCPOS_B64);
                for (let i = 0; i < bin.length; i++) bytes.push(bin.charCodeAt(i) & 0xFF);
                pushText('\n');
            }
            bytes.push(0x1B, 0x45, 0x01);
            pushText('NAMDU COFFEE\n');
            bytes.push(0x1B, 0x45, 0x00);
            pushText('TES KONEKSI PRINTER 58MM\n');
            bytes.push(0x1B, 0x61, 0x00);
            pushText('-'.repeat(32) + '\n');
            pushText('Koneksi : Bluetooth ' + (this.settings.bt_mode === 'ble' ? 'BLE' : 'COM/SPP') + '\n');
            pushText('Kasir   : ' + @js(auth()->user()->name) + '\n');
            pushText('Waktu   : ' + new Date().toLocaleString('id-ID') + '\n');
            pushText('-'.repeat(32) + '\n');
            bytes.push(0x1B, 0x61, 0x01);
            pushText('Koneksi printer OK!\n');
            pushText('Siap cetak struk otomatis.\n');
            bytes.push(0x1B, 0x64, 0x04, 0x1D, 0x56, 0x42, 0x00);
            return new Uint8Array(bytes);
        },

        printCompactTest() {
            const st0 = this.settings;
            const W = Math.min(120, Math.max(30, Number(st0.paper_width_mm) || 58));
            const inner = Math.max(20, W - 10);
            const now = new Date().toLocaleString('id-ID');
            const pname = (st0.usb_printer_name || 'Default').replace(/[<>&]/g, '');
            const body = 'NAMDU COFFEE<br>TES CETAK PRINTER<br>------------------------<br>Printer: ' + pname + '<br>Kertas: ' + W + ' mm<br>' + now + '<br>------------------------<br>Cetak berhasil';
            const css = 'html,body{margin:0;padding:0;background:#fff;color:#000}#a{width:' + inner + 'mm;margin:0 auto;padding:3mm 0;font:700 13.5px/1.4 Consolas,"Courier New",monospace;color:#000;text-align:center}';
            const hMm = st0.paper_height_mode === 'fixed'
                ? Math.max(120, Number(st0.paper_height_mm) || 150)
                : 140;
            const htmlDoc = '<!doctype html><html><head><meta charset="utf-8"><title>Tes Cetak</title><style>' + css + '@page{size:' + W + 'mm ' + hMm + 'mm;margin:0mm !important}html,body{width:' + W + 'mm !important;height:auto !important;min-height:0 !important;margin:0 !important;padding:0 !important;background:#fff !important}</style></head><body><div id="a">' + body + '</div></body></html>';

            const w = window.open('', 'namdu_test_print', 'width=340,height=520');
            if (!w) {
                this.feedback = { type: 'err', message: 'Pop-up diblokir browser. Izinkan pop-up untuk namducoffe.my.id di kanan address bar Chrome lalu coba lagi.' };
                return;
            }
            w.document.open();
            w.document.write(htmlDoc);
            w.document.close();
            w.addEventListener('afterprint', () => { setTimeout(() => { try { w.close(); } catch (_) {} }, 300); });
            setTimeout(() => {
                w.focus();
                w.print();
            }, 300);
        },
        async testPrint() {
            this.testing = true;
            this.feedback = { type: 'info', message: 'Menjalankan tes cetak...' };
            try {
                if (this.settings.connection_type === 'usb') {
                    if (this.settings.usb_mode === 'raw') {
                        const res = await fetch(TEST_USB_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': CSRF_TOKEN_PS,
                            },
                            body: JSON.stringify({ printer_name: this.settings.usb_printer_name }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.feedback = { type: 'ok', message: data.message };
                        } else {
                            this.feedback = { type: 'err', message: data.message || 'Tes cetak USB gagal.' };
                        }
                    } else {
                        this.feedback = { type: 'info', message: 'Mencetak tes struk via browser...' };
                        this.printCompactTest();
                    }
                    return;
                }

                // Bluetooth test
                const payload = this.buildTestBytes();
                if (this.settings.bt_mode === 'serial') {
                    if (!('serial' in navigator)) {
                        throw new Error('Browser ini tidak mendukung Web Serial API. Gunakan Chrome atau Edge.');
                    }
                    const port = await navigator.serial.requestPort();
                    await port.open({ baudRate: 9600 });
                    const writer = port.writable.getWriter();
                    try {
                        for (let i = 0; i < payload.length; i += 64) {
                            await writer.write(payload.slice(i, i + 64));
                            await new Promise(r => setTimeout(r, 20));
                        }
                    } finally {
                        writer.releaseLock();
                        await port.close();
                    }
                    if (!this.settings.bt_device_label) {
                        this.settings.bt_device_label = 'Bluetooth COM/SPP';
                    }
                    this.saveSettings();
                    this.feedback = { type: 'ok', message: 'Tes cetak Bluetooth (COM / SPP) berhasil! Pengaturan telah disimpan.' };
                } else {
                    if (!('bluetooth' in navigator)) {
                        throw new Error('Browser ini tidak mendukung Web Bluetooth API. Gunakan Chrome atau Edge.');
                    }
                    const device = await navigator.bluetooth.requestDevice({
                        acceptAllDevices: true,
                        optionalServices: BLE_SERVICES_PS,
                    });
                    try {
                        const server = await device.gatt.connect();
                        let char = null;
                        for (const svcUuid of BLE_SERVICES_PS) {
                            try {
                                const service = await server.getPrimaryService(svcUuid);
                                const chars = await service.getCharacteristics();
                                char = chars.find(c => c.properties.writeWithoutResponse || c.properties.write);
                                if (char) break;
                            } catch (_) {}
                        }
                        if (!char) {
                            throw new Error('Karakteristik ESC/POS tidak ditemukan pada perangkat Bluetooth ini.');
                        }
                        for (let i = 0; i < payload.length; i += 20) {
                            const chunk = payload.slice(i, i + 20);
                            if (char.properties.writeWithoutResponse) {
                                await char.writeValueWithoutResponse(chunk);
                            } else {
                                await char.writeValue(chunk);
                            }
                            await new Promise(r => setTimeout(r, 15));
                        }
                        await new Promise(r => setTimeout(r, 300));
                        this.settings.bt_device_label = device.name || 'Bluetooth BLE Printer';
                        this.saveSettings();
                        this.feedback = { type: 'ok', message: 'Tes cetak Bluetooth BLE ke "' + this.settings.bt_device_label + '" berhasil! Pengaturan telah disimpan.' };
                    } finally {
                        try {
                            if (device && device.gatt && device.gatt.connected) {
                                device.gatt.disconnect();
                            }
                        } catch (_) {}
                    }
                }
            } catch (err) {
                if (err && err.name === 'NotFoundError') {
                    this.feedback = { type: 'info', message: 'Pemilihan perangkat Bluetooth dibatalkan.' };
                } else {
                    this.feedback = { type: 'err', message: 'Gagal tes cetak: ' + err.message };
                }
            } finally {
                this.testing = false;
            }
        }
    };
}
</script>
@endsection
