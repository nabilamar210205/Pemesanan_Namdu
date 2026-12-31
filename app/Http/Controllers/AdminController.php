<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Table;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

use App\Services\RecipeStockService;

class AdminController extends Controller
{
    protected RecipeStockService $stockService;

    public function __construct(RecipeStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function dashboard(Request $request)
    {
        // 1. Calculations for Statistics Cards
        $today = Carbon::today()->toDateString();
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();

        $paidOrdersToday = Order::whereDate('created_at', $today)
            ->whereHas('payment', fn($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->with(['orderItems.menu.recipeItems.ingredient'])
            ->get();

        $revenueToday = (float) $paidOrdersToday->sum('total_harga');

        $hppToday = 0;
        foreach ($paidOrdersToday as $order) {
            foreach ($order->orderItems as $item) {
                if ($item->menu) {
                    $hppToday += ($item->menu->hpp * $item->qty);
                }
            }
        }
        $netProfitToday = max(0, $revenueToday - $hppToday);
        $profitMarginToday = $revenueToday > 0 ? round(($netProfitToday / $revenueToday) * 100, 1) : 0;

        $revenueWeek = (float) Order::whereBetween('created_at', [$startOfWeek . ' 00:00:00', Carbon::now()->toDateTimeString()])
            ->whereHas('payment', fn($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->sum('total_harga');

        $paidOrdersMonth = Order::whereBetween('created_at', [$startOfMonth . ' 00:00:00', Carbon::now()->toDateTimeString()])
            ->whereHas('payment', fn($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->with(['orderItems.menu.recipeItems.ingredient'])
            ->get();

        $revenueMonth = (float) $paidOrdersMonth->sum('total_harga');

        $hppMonth = 0;
        foreach ($paidOrdersMonth as $order) {
            foreach ($order->orderItems as $item) {
                if ($item->menu) {
                    $hppMonth += ($item->menu->hpp * $item->qty);
                }
            }
        }
        $netProfitMonth = max(0, $revenueMonth - $hppMonth);
        $profitMarginMonth = $revenueMonth > 0 ? round(($netProfitMonth / $revenueMonth) * 100, 1) : 0;

        $totalOrdersToday = Order::whereDate('created_at', $today)->count();
        $totalOrdersPending = Order::where('status_order', 'menunggu_konfirmasi')->count();
        $totalOrdersProcessed = Order::where('status_order', 'diproses')->count();
        
        // 2. Tables stats
        $totalTables = Table::count();
        $occupiedTables = Table::where('status_meja', 'terisi')->count();
        $emptyTables = Table::where('status_meja', 'kosong')->count();

        // 3. Recent orders list
        $recentOrders = Order::with(['table', 'payment'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        if ($request->wantsJson() || $request->ajax()) {
            $hash = md5($revenueToday . '|' . $netProfitToday . '|' . $totalOrdersToday . '|' . $totalOrdersPending . '|' . $recentOrders->pluck('id')->join(',') . '|' . $recentOrders->pluck('updated_at')->join(','));
            return response()->json([
                'hash' => $hash,
                'pending' => $totalOrdersPending,
                'today' => $totalOrdersToday,
                'net_profit_today' => $netProfitToday,
            ]);
        }

        return view('admin.dashboard', compact(
            'revenueToday', 'revenueWeek', 'revenueMonth',
            'netProfitToday', 'hppToday', 'profitMarginToday',
            'netProfitMonth', 'hppMonth', 'profitMarginMonth',
            'totalOrdersToday', 'totalOrdersPending', 'totalOrdersProcessed',
            'totalTables', 'occupiedTables', 'emptyTables', 'recentOrders'
        ));
    }

    // --- User Management CRUD ---
    public function usersIndex()
    {
        $users = User::orderBy('name', 'asc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,kasir,kitchen,bar,host'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function userUpdate(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,kasir,kitchen,bar,host'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function userDestroy(User $user)
    {
        // Don't allow self-deletion
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }

    // --- Order Oversight ---
    public function ordersIndex(Request $request)
    {
        $status = $request->query('status');
        $query = Order::with(['table', 'payment', 'orderItems.menu']);

        if ($status) {
            $query->where('status_order', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function orderDestroy(Order $order)
    {
        $this->stockService->restoreStockForOrder($order);
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Data pesanan berhasil dihapus dan stok bahan baku telah dikembalikan.');
    }
}
