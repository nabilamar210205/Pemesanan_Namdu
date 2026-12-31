<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\IngredientLog;
use App\Services\RecipeStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    protected RecipeStockService $stockService;

    public function __construct(RecipeStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index(Request $request)
    {
        $this->stockService->syncMenuStockAndStatus();

        $search = $request->query('search');
        $status = $request->query('status');

        $query = Ingredient::withCount('menus');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_bahan', 'like', "%{$search}%")
                  ->orWhere('kode_bahan', 'like', "%{$search}%");
            });
        }

        $allIngredients = Ingredient::all();

        // Statistics
        $totalTypes = $allIngredients->count();
        $outOfStockCount = $allIngredients->filter(fn($i) => $i->stok <= 0)->count();
        $lowStockCount = $allIngredients->filter(fn($i) => $i->stok > 0 && $i->stok <= $i->stok_minimal)->count();
        $safeCount = $allIngredients->filter(fn($i) => $i->stok > $i->stok_minimal)->count();

        // Filter status
        if ($status === 'habis') {
            $query->where('stok', '<=', 0);
        } elseif ($status === 'menipis') {
            $query->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimal');
        } elseif ($status === 'aman') {
            $query->whereColumn('stok', '>', 'stok_minimal');
        }

        $ingredients = $query->orderBy('nama_bahan', 'asc')->get();

        return view('admin.ingredients.index', compact(
            'ingredients',
            'search',
            'status',
            'totalTypes',
            'outOfStockCount',
            'lowStockCount',
            'safeCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'kode_bahan' => 'nullable|string|max:50|unique:ingredients,kode_bahan',
            'satuan' => 'required|string|max:50',
            'stok' => 'required|numeric|min:0',
            'stok_minimal' => 'required|numeric|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $kode = $request->kode_bahan;
            if (!$kode) {
                $kode = 'ING-' . strtoupper(Str::random(5));
            }

            $ingredient = Ingredient::create([
                'kode_bahan' => $kode,
                'nama_bahan' => $request->nama_bahan,
                'satuan' => strtolower(trim($request->satuan)),
                'stok' => $request->stok,
                'stok_minimal' => $request->stok_minimal,
                'harga_satuan' => $request->harga_satuan ?? 0,
                'deskripsi' => $request->deskripsi,
            ]);

            // Initial stock log if stok > 0
            if ($request->stok > 0) {
                IngredientLog::create([
                    'ingredient_id' => $ingredient->id,
                    'user_id' => auth()->id(),
                    'tipe' => 'masuk',
                    'jumlah' => $request->stok,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $request->stok,
                    'keterangan' => 'Stok awal pendaftaran bahan baku baru',
                ]);
            }

            $this->stockService->syncMenuStockAndStatus();

            DB::commit();

            return redirect()->route('admin.ingredients.index')->with('success', "Bahan baku '{$ingredient->nama_bahan}' berhasil ditambahkan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan bahan baku: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok_minimal' => 'required|numeric|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $ingredient->update([
            'nama_bahan' => $request->nama_bahan,
            'satuan' => strtolower(trim($request->satuan)),
            'stok_minimal' => $request->stok_minimal,
            'harga_satuan' => $request->harga_satuan ?? 0,
            'deskripsi' => $request->deskripsi,
        ]);

        $this->stockService->syncMenuStockAndStatus();

        return redirect()->route('admin.ingredients.index')->with('success', "Data bahan baku '{$ingredient->nama_bahan}' berhasil diperbarui.");
    }

    public function restock(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'jumlah' => 'required|numeric|gt:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $stokSebelum = (float) $ingredient->stok;
            $jumlah = (float) $request->jumlah;
            $stokSesudah = $stokSebelum + $jumlah;

            $ingredient->update(['stok' => $stokSesudah]);

            $catatan = $request->keterangan ? "Restock bahan baku: {$request->keterangan}" : "Restock bahan baku (+{$jumlah} {$ingredient->satuan})";

            IngredientLog::create([
                'ingredient_id' => $ingredient->id,
                'user_id' => auth()->id(),
                'tipe' => 'masuk',
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $catatan,
            ]);

            $this->stockService->syncMenuStockAndStatus();

            DB::commit();

            return redirect()->route('admin.ingredients.index')->with('success', "Stok bahan baku '{$ingredient->nama_bahan}' berhasil ditambahkan sebanyak {$jumlah} {$ingredient->satuan}. Stok menu terhubung otomatis diperbarui!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal merestock bahan baku: ' . $e->getMessage());
        }
    }

    public function destroy(Ingredient $ingredient)
    {
        if ($ingredient->menus()->count() > 0) {
            return redirect()->back()->with('error', "Gagal menghapus! Bahan baku '{$ingredient->nama_bahan}' masih digunakan pada resep menu.");
        }

        $ingredient->delete();
        $this->stockService->syncMenuStockAndStatus();

        return redirect()->route('admin.ingredients.index')->with('success', "Bahan baku '{$ingredient->nama_bahan}' berhasil dihapus.");
    }

    public function logs(Request $request)
    {
        $ingredientId = $request->query('ingredient_id');
        $tipe = $request->query('tipe');

        $query = IngredientLog::with(['ingredient', 'order', 'user']);

        if ($ingredientId) {
            $query->where('ingredient_id', $ingredientId);
        }

        if ($tipe) {
            $query->where('tipe', $tipe);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(20);
        $ingredients = Ingredient::orderBy('nama_bahan', 'asc')->get();

        return view('admin.ingredients.logs', compact('logs', 'ingredients', 'ingredientId', 'tipe'));
    }
}
