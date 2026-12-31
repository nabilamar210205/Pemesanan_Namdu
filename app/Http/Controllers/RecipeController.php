<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Ingredient;
use App\Models\MenuIngredient;
use App\Services\RecipeStockService;
use Illuminate\Http\Request;

class RecipeController extends Controller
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

        $query = Menu::with(['category', 'recipeItems.ingredient']);

        if ($search) {
            $query->where('nama_menu', 'like', "%{$search}%");
        }

        $menus = $query->orderBy('nama_menu', 'asc')->get();

        return view('admin.recipes.index', compact('menus', 'search'));
    }

    public function show(Menu $menu)
    {
        $this->stockService->syncMenuStockAndStatus($menu);
        $menu->load(['category', 'recipeItems.ingredient']);
        $ingredients = Ingredient::orderBy('nama_bahan', 'asc')->get();

        // Calculate cost per portion based on ingredient price
        $estimatedHpp = 0;
        foreach ($menu->recipeItems as $item) {
            if ($item->ingredient) {
                $estimatedHpp += ($item->jumlah_dibutuhkan * $item->ingredient->harga_satuan);
            }
        }

        return view('admin.recipes.show', compact('menu', 'ingredients', 'estimatedHpp'));
    }

    public function store(Request $request, Menu $menu)
    {
        $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'jumlah_dibutuhkan' => 'required|numeric|gt:0',
            'catatan' => 'nullable|string|max:255',
        ]);

        MenuIngredient::updateOrCreate(
            [
                'menu_id' => $menu->id,
                'ingredient_id' => $request->ingredient_id,
            ],
            [
                'jumlah_dibutuhkan' => $request->jumlah_dibutuhkan,
                'catatan' => $request->catatan,
            ]
        );

        $this->stockService->syncMenuStockAndStatus($menu);

        $ingredient = Ingredient::find($request->ingredient_id);

        return redirect()->route('admin.recipes.show', $menu->id)
            ->with('success', "Bahan baku '{$ingredient->nama_bahan}' berhasil dikonfigurasi ke resep '{$menu->nama_menu}'. Stok menu disinkronkan otomatis.");
    }

    public function destroy(Menu $menu, MenuIngredient $recipe)
    {
        $ingredientName = $recipe->ingredient ? $recipe->ingredient->nama_bahan : 'Bahan Baku';
        $recipe->delete();

        $this->stockService->syncMenuStockAndStatus($menu);

        return redirect()->route('admin.recipes.show', $menu->id)
            ->with('success', "Bahan baku '{$ingredientName}' berhasil dihapus dari resep. Stok menu disinkronkan otomatis.");
    }

    public function updatePrice(Request $request, Menu $menu)
    {
        $request->validate([
            'harga' => 'required|numeric|min:0',
        ]);

        $oldPrice = (float) $menu->harga;
        $newPrice = (float) $request->harga;
        $menu->update(['harga' => $newPrice]);

        return redirect()->route('admin.recipes.show', $menu->id)
            ->with('success', "Harga jual menu '{$menu->nama_menu}' berhasil disimpan menjadi Rp " . number_format($newPrice, 0, ',', '.') . " / porsi.");
    }
}
