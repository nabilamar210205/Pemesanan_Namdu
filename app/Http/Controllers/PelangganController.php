<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Events\OrderCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use App\Services\RecipeStockService;

class PelangganController extends Controller
{
    protected RecipeStockService $stockService;

    public function __construct(RecipeStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        $this->stockService->syncMenuStockAndStatus();
        $categories = Category::with('menus')->get();
        
        $selected_category = $request->query('category_id');
        $query = Menu::where('status', '!=', 'habis');

        if ($selected_category) {
            $query->where('category_id', $selected_category);
        }

        $menus = $query->get();
        $tables = Table::orderBy('nomor_meja', 'asc')->get();

        // Get table from session if scanned
        $table = null;
        if (session()->has('table_id')) {
            $table = Table::find(session('table_id'));
        }

        return view('pelanggan.menu', compact('categories', 'menus', 'table', 'tables', 'selected_category'));
    }

    public function scanTable($token)
    {
        // Mitigasi Celah IDOR: Identifikasi meja wajib menggunakan token acak unik (table_token)
        $table = Table::where('table_token', $token)->firstOrFail();
        
        // Mark table as occupied (terisi)
        $table->update(['status_meja' => 'terisi']);
        
        // Store table ID in session
        session(['table_id' => $table->id]);
        
        return redirect()->route('pelanggan.menu')->with('success', 'Berhasil scan ' . $table->nomor_meja . '. Silakan pilih menu.');
    }

    public function clearTable()
    {
        if (session()->has('table_id')) {
            $table = Table::find(session('table_id'));
            if ($table) {
                $hasActiveOrder = Order::where('table_id', $table->id)
                    ->where('status_order', '!=', 'selesai')
                    ->exists();
                if (!$hasActiveOrder) {
                    $table->update(['status_meja' => 'kosong']);
                }
            }
            session()->forget('table_id');
        }
        return redirect()->route('pelanggan.menu')->with('success', 'Session meja berhasil dihapus.');
    }

    public function checkout(Request $request)
    {
        if (!session()->has('table_id')) {
            return redirect()->back()->with('error', 'Silakan scan QR Code pada meja Anda terlebih dahulu untuk memesan.');
        }

        $request->validate([
            'cart_items' => 'required|json',
            'nama_pemesan' => 'required|string|max:255',
            'metode_bayar' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        // Calculate total before checking duplicate / starting DB transaction
        $cart = json_decode($request->cart_items, true);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang pesanan kosong.');
        }

        // Guard against accidental double-tap / duplicate submit within 5 seconds
        $recentDuplicate = Order::where('table_id', session('table_id'))
            ->where('nama_pemesan', $request->nama_pemesan)
            ->where('status_order', 'menunggu_konfirmasi')
            ->where('created_at', '>=', now()->subSeconds(5))
            ->latest()
            ->first();

        if ($recentDuplicate) {
            return redirect()->route('pelanggan.order.status', $recentDuplicate->id)
                ->with('success', 'Pesanan Anda berhasil dikirim ke kasir.');
        }

        // Validate recipe stock before starting order creation
        $stockCheck = $this->stockService->validateStockForCart($cart);
        if (!$stockCheck['valid']) {
            return redirect()->back()->with('error', implode(' ', $stockCheck['errors']));
        }

        DB::beginTransaction();

        try {
            // Calculate total and prepare items
            $total_harga = 0;
            $items_to_save = [];

            foreach ($cart as $item) {
                $menu = Menu::findOrFail($item['id']);
                
                $subtotal = $menu->harga * $item['qty'];
                $total_harga += $subtotal;

                $items_to_save[] = [
                    'menu_id' => $menu->id,
                    'qty' => $item['qty'],
                    'harga' => $menu->harga,
                    'catatan' => !empty($item['note']) ? Str::limit(trim((string) $item['note']), 255, '') : null,
                ];
            }

            // Create Order (Dine In)
            $kode_order = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            
            $order = Order::create([
                'kode_order' => $kode_order,
                'user_id' => auth()->check() ? auth()->id() : null,
                'table_id' => session('table_id'),
                'nama_pemesan' => $request->nama_pemesan,
                'tipe_pesanan' => 'dine_in',
                'status_order' => 'menunggu_konfirmasi',
                'total_harga' => $total_harga,
                'catatan' => $request->catatan,
            ]);

            // Mark table as occupied (terisi)
            if ($order->table_id) {
                $table = Table::find($order->table_id);
                if ($table) {
                    $table->update(['status_meja' => 'terisi']);
                }
            }
            foreach ($items_to_save as $item) {
                $order->orderItems()->create([
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'catatan' => $item['catatan'],
                ]);
            }

            // Perform automatic recipe-based raw material stock deduction
            $this->stockService->deductStockForOrder($order);

            // Create Payment
            Payment::create([
                'order_id' => $order->id,
                'metode_bayar' => $request->metode_bayar,
                'status_bayar' => 'belum_bayar'
            ]);

            DB::commit();

            // Save order ID to session history
            $order_history = session('customer_orders', []);
            $order_history[] = $order->id;
            session(['customer_orders' => $order_history]);

            // Broadcast Event (graceful fallback if reverb is offline)
            try {
                event(new OrderCreated($order));
            } catch (\Throwable $th) {
                \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
            }

            return redirect()->route('pelanggan.order.status', $order->id)->with('success', 'Pesanan Anda berhasil dikirim ke kasir.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function showStatus(Order $order, Request $request)
    {
        // Mitigasi Celah IDOR: Hanya sesi pelanggan pemilik pesanan atau staf internal yang boleh melihat status pesanan
        $customerOrders = session('customer_orders', []);
        if (!auth()->check() && !in_array($order->id, $customerOrders)) {
            abort(403, 'Anda tidak memiliki akses untuk melihat pesanan ini.');
        }

        $order->load(['orderItems.menu.category', 'table', 'payment']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status_order' => $order->status_order,
                'status_bayar' => optional($order->payment)->status_bayar,
                'items_hash' => md5($order->orderItems->pluck('status_item')->join(','))
            ]);
        }

        return view('pelanggan.status', compact('order'));
    }

    public function history()
    {
        $order_ids = session('customer_orders', []);
        
        $orders = Order::whereIn('id', $order_ids)
            ->with(['orderItems.menu.category', 'table', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pelanggan.history', compact('orders'));
    }
}

