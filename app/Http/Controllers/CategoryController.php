<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menus')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:categories,nama_kategori',
            'station' => 'required|in:kitchen,bar'
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'station' => $request->station
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:categories,nama_kategori,' . $category->id,
            'station' => 'required|in:kitchen,bar'
        ]);

        $category->update([
            'nama_kategori' => $request->nama_kategori,
            'station' => $request->station
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        // cascade deletes menus due to migration definition, or warning
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori beserta menu di dalamnya berhasil dihapus.');
    }
}
