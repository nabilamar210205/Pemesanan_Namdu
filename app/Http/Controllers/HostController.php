<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Order;
use Illuminate\Http\Request;

class HostController extends Controller
{
    public function index(Request $request)
    {
        $tables = Table::with(['orders' => function ($query) {
            $query->whereIn('status_order', ['menunggu_konfirmasi', 'diproses', 'siap_diambil'])
                  ->orderBy('created_at', 'desc');
        }])->orderBy('nomor_meja', 'asc')->get();

        $occupiedCount = $tables->where('status_meja', 'terisi')->count();
        $emptyCount = $tables->where('status_meja', 'kosong')->count();

        if ($request->wantsJson() || $request->ajax()) {
            $hash = md5($tables->pluck('id')->join(',') . '|' . $tables->pluck('status_meja')->join(',') . '|' . $tables->pluck('updated_at')->join(','));
            return response()->json([
                'occupied_count' => $occupiedCount,
                'empty_count' => $emptyCount,
                'hash' => $hash
            ]);
        }

        return view('host.dashboard', compact('tables', 'occupiedCount', 'emptyCount'));
    }

    public function updateTableStatus(Table $table, Request $request)
    {
        $request->validate([
            'status_meja' => 'required|in:kosong,terisi'
        ]);

        $table->update([
            'status_meja' => $request->status_meja
        ]);

        return redirect()->back()->with('success', 'Status ' . $table->nomor_meja . ' berhasil diubah menjadi: ' . strtoupper($request->status_meja));
    }
}
