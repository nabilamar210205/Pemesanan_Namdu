<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Delivery;
use App\Events\OrderStatusUpdated;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $driverId = auth()->id();

        // 1. Ready to be delivered: status 'siap_diambil' and no driver assigned yet
        $ready_deliveries = Order::where('tipe_pesanan', 'delivery')
            ->where('status_order', 'siap_diambil')
            ->whereHas('delivery', function ($q) {
                $q->whereNull('driver_id');
            })
            ->with(['orderItems.menu', 'delivery', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Preparing in kitchen: status 'diproses'
        $preparing_deliveries = Order::where('tipe_pesanan', 'delivery')
            ->where('status_order', 'diproses')
            ->with(['orderItems.menu', 'delivery'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Active delivery assigned to current driver: status 'sedang_diantar'
        $active_deliveries = Order::where('tipe_pesanan', 'delivery')
            ->where('status_order', 'sedang_diantar')
            ->whereHas('delivery', function ($q) use ($driverId) {
                $q->where('driver_id', $driverId);
            })
            ->with(['orderItems.menu', 'delivery', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 4. Driver's completed deliveries today
        $today = Carbon::today()->toDateString();
        $completed_deliveries = Order::where('tipe_pesanan', 'delivery')
            ->where('status_order', 'selesai')
            ->whereHas('delivery', function ($q) use ($driverId) {
                $q->where('driver_id', $driverId);
            })
            ->whereDate('updated_at', $today)
            ->with(['orderItems.menu', 'delivery', 'payment'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $total_earnings = $completed_deliveries->sum('delivery.ongkir');

        if ($request->wantsJson() || $request->ajax()) {
            $hash = md5($ready_deliveries->pluck('id')->join(',') . '|' . $preparing_deliveries->pluck('id')->join(',') . '|' . $active_deliveries->pluck('id')->join(',') . '|' . $completed_deliveries->pluck('id')->join(','));
            return response()->json([
                'ready_count' => $ready_deliveries->count(),
                'hash' => $hash
            ]);
        }

        return view('driver.dashboard', compact(
            'ready_deliveries',
            'preparing_deliveries',
            'active_deliveries',
            'completed_deliveries',
            'total_earnings'
        ));
    }

    public function takeOrder(Order $order)
    {
        // Double check eligibility
        if ($order->tipe_pesanan !== 'delivery') {
            return redirect()->back()->with('error', 'Pesanan ini bukan bertipe pengantaran.');
        }

        if ($order->status_order !== 'siap_diambil') {
            return redirect()->back()->with('error', 'Pesanan belum siap diantar atau sudah diambil driver lain.');
        }

        DB::beginTransaction();
        try {
            $delivery = $order->delivery;
            if (!$delivery || $delivery->driver_id !== null) {
                throw new \Exception('Pesanan sudah diambil oleh kurir lain.');
            }

            // Assign driver and update order status
            $delivery->update(['driver_id' => auth()->id()]);
            $order->update(['status_order' => 'sedang_diantar']);

            DB::commit();

            // Broadcast status update to customer and cashier
            event(new OrderStatusUpdated($order));

            return redirect()->route('driver.dashboard')->with('success', 'Pesanan ' . $order->kode_order . ' berhasil diambil. Silakan mulai melakukan pengantaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengambil pesanan: ' . $e->getMessage());
        }
    }

    public function completeOrder(Order $order, Request $request)
    {
        if ($order->tipe_pesanan !== 'delivery') {
            return redirect()->back()->with('error', 'Pesanan ini bukan bertipe pengantaran.');
        }

        $request->validate([
            'uang_bayar' => 'required|numeric|min:' . $order->total_harga
        ]);

        DB::beginTransaction();
        try {
            // Update payment to paid
            $payment = $order->payment;
            $alreadyPaid = $payment && $payment->status_bayar === 'sudah_bayar';

            if ($payment && !$alreadyPaid) {
                $payment->update([
                    'status_bayar' => 'sudah_bayar',
                    'nominal_diterima' => $order->total_harga,
                    'uang_kembalian' => 0,
                    'waktu_transaksi' => now(),
                ]);
            }

            // Update order status to selesai
            $order->update(['status_order' => 'selesai']);

            DB::commit();

            // Broadcast status update to customer and cashier
            event(new OrderStatusUpdated($order));

            $kembalian = $request->uang_bayar - $order->total_harga;

            return redirect()->route('driver.dashboard')->with('success', 'Pesanan ' . $order->kode_order . ' selesai diantar! Uang diterima: Rp ' . number_format($request->uang_bayar, 0, ',', '.') . ', Kembalian: Rp ' . number_format($kembalian, 0, ',', '.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyelesaikan pesanan: ' . $e->getMessage());
        }
    }
}
