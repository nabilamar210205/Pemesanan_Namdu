<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Services\RecipeStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    protected RecipeStockService $stockService;

    public function __construct(RecipeStockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $this->stockService->syncMenuStockAndStatus();
        $menus = Menu::with(['category', 'recipeItems'])->get();
        $categories = Category::all();
        return view('admin.menus.index', compact('menus', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,menipis,habis',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('menus', 'public');
        }

        $menu = Menu::create([
            'category_id' => $request->category_id,
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
            'gambar' => $gambarPath
        ]);

        $this->stockService->syncMenuStockAndStatus($menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'status' => 'required|in:tersedia,menipis,habis',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $gambarPath = $menu->gambar;
        if ($request->hasFile('gambar')) {
            // Delete old image if it exists
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $gambarPath = $request->file('gambar')->store('menus', 'public');
        }

        $menu->update([
            'category_id' => $request->category_id,
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'status' => $request->status,
            'gambar' => $gambarPath
        ]);

        $this->stockService->syncMenuStockAndStatus($menu);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}
