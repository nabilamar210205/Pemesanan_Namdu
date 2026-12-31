<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Table;
use App\Events\OrderStatusUpdated;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function index(Request $request)
    {
        return $this->stationDashboard($request, 'kitchen');
    }

    public function barIndex(Request $request)
    {
        return $this->stationDashboard($request, 'bar');
    }

    protected function stationDashboard(Request $request, string $station)
    {
        // Get active & PAID orders that have items belonging to this station (kitchen = makanan, bar = minuman)
        $orders = Order::whereIn('status_order', ['diproses', 'siap_diambil'])
            ->whereHas('payment', fn ($q) => $q->where('status_bayar', 'sudah_bayar'))
            ->whereHas('orderItems.menu.category', function ($q) use ($station) {
                $q->where('station', $station);
            })
            ->whereHas('orderItems', function ($q) use ($station) {
                $q->whereIn('status_item', ['diproses', 'siap_diambil'])
                  ->whereHas('menu.category', fn ($cq) => $cq->where('station', $station));
            })
            ->with(['orderItems' => function ($q) use ($station) {
                $q->whereHas('menu.category', fn ($cq) => $cq->where('station', $station))
                  ->with('menu.category');
            }, 'table'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($order) use ($station) {
                $order->station_status = $order->stationStatus($station) ?? 'diproses';
                return $order;
            });

        if ($request->wantsJson() || $request->ajax()) {
            $orderHash = md5(
                $orders->pluck('id')->join(',') . '|' .
                $orders->pluck('station_status')->join(',') . '|' .
                $orders->pluck('updated_at')->join(',')
            );
            return response()->json([
                'count' => $orders->count(),
                'diproses_count' => $orders->where('station_status', 'diproses')->count(),
                'hash' => $orderHash
            ]);
        }

        return view('kitchen.dashboard', compact('orders', 'station'));
    }

    public function updateStatus(Order $order, Request $request)
    {
        $request->validate([
            'status_order' => 'required|in:diproses,siap_diambil,selesai'
        ]);

        $station = auth()->user()->role === 'bar' ? 'bar' : 'kitchen';
        $status = $request->status_order;

        // Update only items belonging to the current staff's station (kitchen or bar)
        $order->orderItems()
            ->whereHas('menu.category', fn ($q) => $q->where('station', $station))
            ->update(['status_item' => $status]);

        $order->syncStatusFromItems();

        // Broadcast status update to customer (graceful fallback if reverb is offline)
        try {
            event(new OrderStatusUpdated($order));
        } catch (\Throwable $th) {
            \Illuminate\Support\Facades\Log::info("Broadcast skipped: " . $th->getMessage());
        }

        $stationLabel = $station === 'bar' ? 'Bar (Minuman)' : 'Kitchen (Makanan)';
        return redirect()->back()->with('success', "Status {$stationLabel} untuk pesanan {$order->kode_order} berhasil diubah menjadi: " . ucfirst(str_replace('_', ' ', $status)));
    }
}
