<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\OrderItem;
use App\Events\OrderCreated;
use App\Events\OrderStatusUpdated;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Services\RecipeStockService;

class KasirController extends Controller
{
    protected RecipeStockService $stockService;

    public function __construct(RecipeStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        // Get orders that are not finished yet, ordered by newest
        $pending_orders = Order::where('status_order', 'menunggu_konfirmasi')
            ->with(['orderItems.menu', 'table', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        $active_orders = Order::where(function ($query) {
                $query->whereIn('status_order', ['diproses', 'siap_diambil'])
                    ->orWhere(function ($q) {
                        $q->where('status_order', 'selesai')
                          ->whereHas('payment', fn($p) => $p->where('status_bayar', 'belum_bayar'));
                    });
            })
            ->with(['orderItems.menu', 'table', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($request->wantsJson() || $request->ajax()) {
            $hash = md5($pending_orders->pluck('id')->join(',') . '|' . $active_orders->pluck('id')->join(',') . '|' . $active_orders->pluck('status_order')->join(',') . '|' . $active_orders->pluck('updated_at')->join(','));
            return response()->json([
                'pending_count' => $pending_orders->count(),
                'active_count' => $active_orders->count(),
                'hash' => $hash
            ]);
        }

        $menus = Menu::with('category')->orderBy('nama_menu', 'asc')->get();

        return view('kasir.dashboard', compact('pending_orders', 'active_orders', 'menus'));
    }

    public function confirmOrder(Order $order)
    {
        $order->update(['status_order' => 'diproses']);

        if ($order->tipe_pesanan === 'dine_in' && $order->table_id) {
            $table = Table::find($order->table_id);
            if ($table) {
                $table->update(['status_meja' => 'terisi']);
            }
        }
        
        // Broadcast status update to customer (graceful fallback if reverb is offline)
        try {
            event(new OrderStatusUpdated($order));
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
        }

        return redirect()->back()->with('success', 'Pesanan ' . $order->kode_order . ' dikonfirmasi. Silakan proses pembayaran agar diteruskan ke Kitchen & Bar.');
    }

    public function updateOrderItems(Order $order, Request $request)
    {
        if (optional($order->payment)->status_bayar === 'sudah_bayar') {
            return redirect()->back()->with('error', 'Pesanan yang sudah dibayar tidak dapat diubah lagi.');
        }

        $request->validate([
            'items_json' => 'required|json',
            'catatan' => 'nullable|string|max:500',
        ]);

        $items = json_decode($request->items_json, true);
        if (empty($items) || !is_array($items)) {
            return redirect()->back()->with('error', 'Pesanan harus memiliki minimal 1 menu.');
        }

        DB::beginTransaction();
        try {
            // 1. Kembalikan stok bahan baku dari item lama terlebih dahulu
            $this->stockService->restoreStockForOrder($order);

            // 2. Validasi stok bahan baku untuk daftar menu baru
            $cartForValidation = [];
            foreach ($items as $it) {
                if ((int)($it['qty'] ?? 0) > 0) {
                    $cartForValidation[] = [
                        'id' => (int)$it['id'],
                        'qty' => (int)$it['qty'],
                        'note' => !empty($it['note']) ? Str::limit(trim((string) $it['note']), 255, '') : null,
                    ];
                }
            }
            if (empty($cartForValidation)) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Pesanan harus memiliki minimal 1 menu.');
            }

            $stockCheck = $this->stockService->validateStockForCart($cartForValidation);
            if (!$stockCheck['valid']) {
                DB::rollBack();
                return redirect()->back()->with('error', implode(' ', $stockCheck['errors']));
            }

            // 3. Ganti item pesanan & hitung ulang total
            $order->orderItems()->delete();
            $totalHarga = 0;
            foreach ($cartForValidation as $ci) {
                $menu = Menu::findOrFail($ci['id']);
                $totalHarga += $menu->harga * $ci['qty'];
                $order->orderItems()->create([
                    'menu_id' => $menu->id,
                    'qty' => $ci['qty'],
                    'harga' => $menu->harga,
                    'catatan' => $ci['note'] ?? null,
                    'status_item' => 'diproses',
                ]);
            }

            $order->update([
                'total_harga' => $totalHarga,
                'catatan' => $request->catatan,
            ]);

            // 4. Potong stok bahan baku sesuai menu baru
            $this->stockService->deductStockForOrder($order);

            DB::commit();

            try {
                event(new OrderStatusUpdated($order));
            } catch (\Throwable $th) {
                \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
            }

            return redirect()->back()->with('success', "Pesanan {$order->kode_order} berhasil diperbarui atas persetujuan pelanggan.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui pesanan: ' . $e->getMessage());
        }
    }

    public function markAsPaid(Order $order, Request $request)
    {
        $request->validate([
            'metode_bayar' => 'required|in:tunai,qris,debit',
            'uang_bayar' => 'required_if:metode_bayar,tunai|nullable|numeric|min:' . $order->total_harga,
        ]);

        $metodeBayar = $request->metode_bayar;
        $uangBayar = $metodeBayar === 'tunai' ? (float) $request->uang_bayar : (float) $order->total_harga;
        $kembalian = $metodeBayar === 'tunai' ? ($uangBayar - $order->total_harga) : 0;

        DB::beginTransaction();
        try {
            $payment = $order->payment;
            if ($payment) {
                $payment->update([
                    'metode_bayar' => $metodeBayar,
                    'status_bayar' => 'sudah_bayar',
                    'nominal_diterima' => $uangBayar,
                    'uang_kembalian' => $kembalian,
                    'waktu_transaksi' => now(),
                    'kasir_id' => auth()->id(),
                ]);
            } else {
                Payment::create([
                    'order_id' => $order->id,
                    'metode_bayar' => $metodeBayar,
                    'status_bayar' => 'sudah_bayar',
                    'nominal_diterima' => $uangBayar,
                    'uang_kembalian' => $kembalian,
                    'waktu_transaksi' => now(),
                    'kasir_id' => auth()->id(),
                ]);
            }

            // Item kategori Bar otomatis berstatus 'siap_diambil' saat pembayaran lunas
            $order->orderItems()
                ->whereHas('menu.category', fn ($q) => $q->where('station', 'bar'))
                ->update(['status_item' => 'siap_diambil']);

            $order->syncStatusFromItems();

            DB::commit();

            // Broadcast status update to customer (graceful fallback if reverb is offline)
            try {
                event(new OrderStatusUpdated($order));
            } catch (\Throwable $th) {
                \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
            }

            return redirect()->back()
                ->with('success', 'Pembayaran Lunas & pesanan diteruskan ke Kitchen/Bar! Uang Diterima: Rp ' . number_format($uangBayar, 0, ',', '.') . ', Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'))
                ->with('auto_print_order_id', $order->id)
                ->with('auto_print_kode_order', $order->kode_order);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function printReceipt(Order $order)
    {
        $order->load(['orderItems.menu', 'table', 'payment.kasir']);
        $printers = $this->getLocalThermalPrinters();
        $defaultPrinter = $printers[0] ?? '58mm Series Printer';
        foreach ($printers as $pName) {
            if (preg_match('/58mm|80mm|thermal|pos|rpp|vsc|panda|eppos|xprinter|blueprint|iware|zjiang/i', $pName)) {
                $defaultPrinter = $pName;
                break;
            }
        }
        $logoPath = storage_path('app' . DIRECTORY_SEPARATOR . 'escpos_logo_namdu.bin');
        $logoEscPosBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        return view('kasir.receipt', compact('order', 'printers', 'defaultPrinter', 'logoEscPosBase64'));
    }

    public function printerSettings()
    {
        $printers = $this->getLocalThermalPrinters();
        $defaultPrinter = $printers[0] ?? '58mm Series Printer';
        foreach ($printers as $pName) {
            if (preg_match('/58mm|80mm|thermal|pos|rpp|vsc|panda|eppos|xprinter|blueprint|iware|zjiang/i', $pName)) {
                $defaultPrinter = $pName;
                break;
            }
        }
        $isWindows = PHP_OS_FAMILY === 'Windows';
        $logoPath = storage_path('app' . DIRECTORY_SEPARATOR . 'escpos_logo_namdu.bin');
        $logoEscPosBase64 = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';

        return view('kasir.printer-settings', compact('printers', 'defaultPrinter', 'isWindows', 'logoEscPosBase64'));
    }

    public function testUsbPrint(Request $request)
    {
        $request->validate([
            'printer_name' => 'required|string|max:150',
        ]);

        $printerName = trim($request->input('printer_name'));
        $installed = $this->getLocalThermalPrinters();
        if (!empty($installed) && !in_array($printerName, $installed, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Printer "' . $printerName . '" tidak ditemukan pada sistem Windows.',
            ], 422);
        }

        if (PHP_OS_FAMILY !== 'Windows') {
            return response()->json([
                'success' => false,
                'message' => 'Cetak USB Raw langsung hanya didukung pada server Windows. Gunakan Dialog Browser atau Bluetooth.',
            ], 400);
        }

        try {
            $escpos = $this->buildTestEscPosReceipt($printerName);
            $this->sendRawEscPosToWindows($printerName, $escpos);

            return response()->json([
                'success' => true,
                'message' => 'Tes cetak berhasil dikirim ke printer USB "' . $printerName . '".',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal tes cetak USB: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function printUsbRaw(Request $request, Order $order)
    {
        $request->validate([
            'printer_name' => 'required|string|max:150',
        ]);

        $order->load(['orderItems.menu', 'table', 'payment.kasir', 'delivery']);
        $printerName = trim($request->input('printer_name'));

        // Pastikan nama printer valid (hanya printer yang benar-benar terpasang di sistem)
        $installed = $this->getLocalThermalPrinters();
        if (!empty($installed) && !in_array($printerName, $installed, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Printer "' . $printerName . '" tidak ditemukan pada sistem Windows.',
            ], 422);
        }

        if (PHP_OS_FAMILY !== 'Windows') {
            return response()->json([
                'success' => false,
                'message' => 'Cetak USB Raw langsung hanya didukung pada server Windows. Gunakan Cetak Browser atau Bluetooth.',
            ], 400);
        }

        try {
            $escpos = $this->buildEscPosReceipt($order);
            $this->sendRawEscPosToWindows($printerName, $escpos);

            return response()->json([
                'success' => true,
                'message' => 'Struk berhasil dicetak ke printer USB "' . $printerName . '" (ukuran pas 58mm, tanpa kertas kosong).',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal cetak USB Raw: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function sendRawEscPosToWindows(string $printerName, string $escpos): void
    {
        $b64Payload = base64_encode($escpos);
        $b64Printer = base64_encode($printerName);
        $scriptPath = base_path('scripts' . DIRECTORY_SEPARATOR . 'raw_print.ps1');

        if (!file_exists($scriptPath)) {
            throw new \RuntimeException('File helper scripts/raw_print.ps1 tidak ditemukan.');
        }

        $psExe = 'C:\\Windows\\System32\\WindowsPowerShell\\v1.0\\powershell.exe';
        if (!file_exists($psExe)) {
            $psExe = 'powershell';
        }

        $cmd = [
            $psExe,
            '-NoProfile',
            '-NonInteractive',
            '-ExecutionPolicy', 'Bypass',
            '-File', $scriptPath,
            '-PrinterNameBase64', $b64Printer,
            '-PayloadBase64', $b64Payload,
        ];

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        // Pass null for env so child inherits full Windows PATH, SystemRoot, WINDIR, TEMP
        $proc = proc_open($cmd, $descriptors, $pipes, base_path(), null);

        if (!is_resource($proc)) {
            throw new \RuntimeException('Gagal menjalankan proses PowerShell untuk cetak USB.');
        }

        fclose($pipes[0]);
        $stdout = trim(stream_get_contents($pipes[1]));
        $stderr = trim(stream_get_contents($pipes[2]));
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($proc);

        if ($exitCode !== 0 || !str_starts_with($stdout, 'PRINT_OK:')) {
            $detail = trim($stdout . ' ' . $stderr);
            throw new \RuntimeException($detail !== '' ? $detail : 'Exit code ' . $exitCode);
        }
    }

    private function buildTestEscPosReceipt(string $printerName): string
    {
        $w = 32;
        $line = str_repeat('-', $w) . "\n";
        $ESC = "\x1B";
        $GS = "\x1D";

        $buf = "";
        $buf .= $ESC . "@";
        $buf .= $ESC . "a\x01";
        $logoPath = storage_path('app' . DIRECTORY_SEPARATOR . 'escpos_logo_namdu.bin');
        if (file_exists($logoPath)) {
            $buf .= file_get_contents($logoPath);
            $buf .= "\n";
        }
        $buf .= $ESC . "E\x01" . "NAMDU COFFEE\n" . $ESC . "E\x00";
        $buf .= "TES KONEKSI PRINTER 58MM\n";
        $buf .= $ESC . "a\x00";
        $buf .= $line;
        $buf .= "Printer : " . substr($printerName, 0, 22) . "\n";
        $buf .= "Koneksi : USB RAW ESC/POS\n";
        $buf .= "Kasir   : " . (auth()->check() ? substr(auth()->user()->name, 0, 22) : 'Kasir') . "\n";
        $buf .= "Waktu   : " . now()->format('d/m/Y H:i') . " WIB\n";
        $buf .= $line;
        $buf .= $ESC . "a\x01";
        $buf .= "Koneksi printer OK!\n";
        $buf .= "Siap cetak struk otomatis.\n";
        $buf .= $ESC . "d\x04";
        $buf .= $GS . "V\x42\x00";

        return $buf;
    }

    private function getLocalThermalPrinters(): array
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return [];
        }
        return \Illuminate\Support\Facades\Cache::remember('namdu_local_windows_printers', 300, function () {
            try {
                $out = @shell_exec('powershell -NoProfile -NonInteractive -Command "Get-Printer | Where-Object { $_.PrinterStatus -notmatch \'PendingDeletion\' } | Select-Object -ExpandProperty Name"');
                if (!$out) {
                    return [];
                }
                return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $out))));
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    private function buildEscPosReceipt(Order $order): string
    {
        $w = 32; // Standar lebar cetak efektif kertas thermal 58mm (48mm print head = 32 kolom Font A)
        $line = str_repeat('-', $w) . "\n";
        $fmtPair = function (string $left, string $right) use ($w): string {
            $left = preg_replace('/[^\x20-\x7E]/', '', $left);
            $right = preg_replace('/[^\x20-\x7E]/', '', $right);
            $maxLeft = max(1, $w - strlen($right) - 1);
            if (strlen($left) > $maxLeft) {
                $left = substr($left, 0, $maxLeft);
            }
            $spaces = max(1, $w - strlen($left) - strlen($right));
            return $left . str_repeat(' ', $spaces) . $right . "\n";
        };
        $wrap = function (string $text) use ($w): string {
            $clean = preg_replace('/[^\x20-\x7E]/', '', $text);
            return wordwrap($clean, $w, "\n", true) . "\n";
        };
        $rp = fn ($num) => 'Rp ' . number_format((float) $num, 0, ',', '.');

        $ESC = "\x1B";
        $GS = "\x1D";

        $buf = "";
        $buf .= $ESC . "@";           // Reset/Init printer
        $buf .= $ESC . "a\x01";       // Align Center
        $logoPath = storage_path('app' . DIRECTORY_SEPARATOR . 'escpos_logo_namdu.bin');
        if (file_exists($logoPath)) {
            $buf .= file_get_contents($logoPath);
            $buf .= "\n";
        }
        $buf .= $ESC . "E\x01";       // Bold ON
        $buf .= "NAMDU COFFEE\n";
        $buf .= $ESC . "E\x00";       // Bold OFF
        $buf .= $wrap("Jl. Veteran Blok Beringin No.14, Nagri Kaler, Purwakarta");
        $buf .= "Telp: 0812-3456-7890\n";

        $buf .= $ESC . "a\x00";       // Align Left
        $buf .= $line;

        $tgl = ($order->payment && $order->payment->waktu_transaksi)
            ? $order->payment->waktu_transaksi->format('d/m/Y H:i')
            : $order->created_at->format('d/m/Y H:i');
        $kasir = ($order->payment && $order->payment->kasir)
            ? $order->payment->kasir->name
            : (auth()->check() ? auth()->user()->name : 'Kasir Namdu');
        $tipe = $order->tipe_pesanan === 'dine_in'
            ? ('Dine In - ' . ($order->table ? $order->table->nomor_meja : 'Meja'))
            : 'Takeaway (POS)';
        $pemesan = $order->nama_pemesan ?: 'Pelanggan';

        $buf .= $wrap("Kode   : " . $order->kode_order);
        $buf .= $wrap("Tanggal: " . $tgl . " WIB");
        $buf .= $wrap("Kasir  : " . $kasir);
        $buf .= $wrap("Tipe   : " . $tipe);
        $buf .= $wrap("Pemesan: " . $pemesan);
        $buf .= $line;

        foreach ($order->orderItems as $item) {
            $nama = $item->menu ? $item->menu->nama_menu : 'Menu';
            $sub = $item->harga * $item->qty;
            $buf .= $ESC . "E\x01" . $wrap($nama) . $ESC . "E\x00";
            $buf .= $fmtPair("  " . $item->qty . "x " . $rp($item->harga), $rp($sub));
            if (!empty($item->catatan)) {
                $buf .= $wrap("  Catatan: " . $item->catatan);
            }
        }

        $buf .= $line;
        $buf .= $ESC . "E\x01";
        $buf .= $fmtPair("TOTAL AKHIR", $rp($order->total_harga));
        $buf .= $ESC . "E\x00";

        $metode = $order->payment ? strtoupper($order->payment->metode_bayar) : 'KASIR';
        $buf .= $fmtPair("Pembayaran", $metode);

        if ($order->payment && $order->payment->nominal_diterima) {
            $lblBayar = $order->payment->metode_bayar === 'tunai' ? 'Tunai Diterima' : 'Nominal Bayar';
            $buf .= $fmtPair($lblBayar, $rp($order->payment->nominal_diterima));
            if ($order->payment->metode_bayar === 'tunai') {
                $buf .= $fmtPair("Kembalian", $rp($order->payment->uang_kembalian));
            }
        }

        $status = ($order->payment && $order->payment->status_bayar === 'sudah_bayar') ? 'LUNAS' : 'BELUM BAYAR';
        $buf .= $ESC . "E\x01" . $fmtPair("Status", $status) . $ESC . "E\x00";
        $buf .= $line;

        $buf .= $ESC . "a\x01"; // Align Center
        $buf .= "Terima kasih atas kunjungan Anda\n";
        $buf .= "Namdu Coffee & Eatery\n";
        $buf .= "https://namducoffe.my.id/\n";
        $buf .= $ESC . "d\x04"; // Feed tepat 4 baris saja (anti kertas kosong panjang!)
        $buf .= $GS . "V\x42\x00"; // Auto-cut jika printer mendukung (diabaikan aman oleh printer manual tear)

        return $buf;
    }

    public function transactions(Request $request)
    {
        $date = $request->query('date', Carbon::today()->toDateString());
        
        $orders = Order::whereDate('created_at', $date)
            ->with(['payment', 'table'])
            ->orderBy('created_at', 'desc')
            ->get();

        $total_pendapatan = $orders->where('payment.status_bayar', 'sudah_bayar')->sum('total_harga');
        $total_transaksi = $orders->count();

        return view('kasir.transactions', compact('orders', 'date', 'total_pendapatan', 'total_transaksi'));
    }

    // --- POS (Point of Sale) panel ---
    public function pos()
    {
        $this->stockService->syncMenuStockAndStatus();
        $categories = Category::with('menus')->get();
        $menus = Menu::where('status', '!=', 'habis')->get();
        $tables = Table::where('status_meja', 'kosong')->orderBy('nomor_meja', 'asc')->get();
        return view('kasir.pos', compact('categories', 'menus', 'tables'));
    }

    public function posStore(Request $request)
    {
        $request->validate([
            'tipe_pesanan' => 'required|in:dine_in,takeaway',
            'table_id' => 'required_if:tipe_pesanan,dine_in|nullable|exists:tables,id',
            'nama_penerima' => 'nullable|string',
            'nama_pemesan' => 'nullable|string',
            'cart_items' => 'nullable',
            'cart' => 'nullable',
            'catatan' => 'nullable|string',
            'metode_bayar' => 'required|in:tunai,qris,debit',
            'uang_bayar' => 'required_if:metode_bayar,tunai|nullable|numeric',
        ]);

        $rawCart = $request->cart_items ?: $request->cart;
        $cart = is_string($rawCart) ? json_decode($rawCart, true) : $rawCart;
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang belanja POS kosong.');
        }

        // Check raw material recipe stock
        $stockCheck = $this->stockService->validateStockForCart($cart);
        if (!$stockCheck['valid']) {
            return redirect()->back()->with('error', implode(' ', $stockCheck['errors']));
        }

        DB::beginTransaction();

        try {
            $total_harga = 0;
            $items_to_save = [];

            foreach ($cart as $item) {
                $menu = Menu::with('category')->findOrFail($item['id']);

                $subtotal = $menu->harga * $item['qty'];
                $total_harga += $subtotal;

                $items_to_save[] = [
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'harga' => $menu->harga,
                    'catatan' => !empty($item['note']) ? Str::limit(trim((string) $item['note']), 255, '') : null,
                    'status_item' => optional($menu->category)->station === 'bar' ? 'siap_diambil' : 'diproses',
                ];
            }

            $uangBayar = $request->metode_bayar === 'tunai' ? (float) $request->uang_bayar : (float) $total_harga;
            if ($uangBayar < $total_harga) {
                throw new \Exception("Uang diterima kurang dari total harga.");
            }

            // Calculate Customer / Recipient name
            $namaPemesan = $request->nama_penerima ?: ($request->nama_pemesan ?: 'Konsumen POS');

            // Create Order
            $kode_order = 'POS-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            
            // POS orders are automatically confirmed as 'diproses' so they go to kitchen straight away
            $order = Order::create([
                'kode_order' => $kode_order,
                'user_id' => auth()->id(),
                'table_id' => $request->tipe_pesanan === 'dine_in' ? $request->table_id : null,
                'nama_pemesan' => $namaPemesan,
                'tipe_pesanan' => $request->tipe_pesanan,
                'status_order' => 'diproses',
                'total_harga' => $total_harga,
                'catatan' => $request->catatan,
            ]);

            // Mark table as occupied if dine_in
            if ($request->tipe_pesanan === 'dine_in' && $request->table_id) {
                $table = Table::find($request->table_id);
                if ($table) {
                    $table->update(['status_meja' => 'terisi']);
                }
            }

            // Save Order Items
            foreach ($items_to_save as $item) {
                $order->orderItems()->create([
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'catatan' => $item['catatan'],
                    'status_item' => $item['status_item'],
                ]);
            }

            $order->syncStatusFromItems();

            // Perform automatic raw material stock deduction
            $this->stockService->deductStockForOrder($order);

            $kembalian = $request->metode_bayar === 'tunai' ? ($uangBayar - $total_harga) : 0;

            // Create Payment (marked as paid immediately since POS is paid at cash counter)
            Payment::create([
                'order_id' => $order->id,
                'metode_bayar' => $request->metode_bayar,
                'status_bayar' => 'sudah_bayar',
                'nominal_diterima' => $uangBayar,
                'uang_kembalian' => $kembalian,
                'waktu_transaksi' => now(),
                'kasir_id' => auth()->id(),
            ]);

            DB::commit();

            // Broadcast Event for Kitchen (graceful fallback if reverb is offline)
            try {
                event(new OrderCreated($order));
            } catch (\Throwable $th) {
                \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
            }

            return redirect()->route('kasir.dashboard')
                ->with('success', 'Pesanan POS berhasil dibuat! Metode: ' . strtoupper($request->metode_bayar) . ', Uang Diterima: Rp ' . number_format($uangBayar, 0, ',', '.') . ', Kembalian: Rp ' . number_format($kembalian, 0, ',', '.') . '.')
                ->with('auto_print_order_id', $order->id)
                ->with('auto_print_kode_order', $order->kode_order);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
