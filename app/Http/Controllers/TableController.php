<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $tables = Table::orderBy('nomor_meja', 'asc')->get();

        if ($request->wantsJson() || $request->ajax()) {
            $payload = $tables->map(fn ($t) => [
                'id' => (int) $t->id,
                'nomor_meja' => (string) $t->nomor_meja,
                'status_meja' => (string) $t->status_meja,
            ])->values();

            return response()->json([
                'tables' => $payload,
                'hash' => md5($payload->toJson()),
            ]);
        }

        return view('admin.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:255|unique:tables,nomor_meja'
        ]);

        $token = 'tbl_' . Str::random(24);
        $scanUrl = url('/dine-in/table/' . $token);

        $table = Table::create([
            'nomor_meja' => $request->nomor_meja,
            'table_token' => $token,
            'qr_code' => $scanUrl,
            'status_meja' => 'kosong'
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'nomor_meja' => 'required|string|max:255|unique:tables,nomor_meja,' . $table->id,
            'status_meja' => 'required|in:kosong,terisi'
        ]);

        $token = $table->table_token ?: ('tbl_' . Str::random(24));
        $scanUrl = url('/dine-in/table/' . $token);

        $table->update([
            'nomor_meja' => $request->nomor_meja,
            'table_token' => $token,
            'status_meja' => $request->status_meja,
            'qr_code' => $scanUrl
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus.');
    }

    public function downloadQr(Table $table)
    {
        // Return a printable QR Code single view
        return view('admin.tables.print-qr', compact('table'));
    }
}
