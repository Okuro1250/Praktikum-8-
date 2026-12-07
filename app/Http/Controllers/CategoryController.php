<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Ngebaca semua kategori yang ada di database
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    /*** Create: bikin kategori baru.*/
    public function create()
    {
        return view('categories.create');
    }

    // STORE: Menyimpan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil dibuat!.');
    }

    // Nampilin detail kategori
    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return view('categories.show', compact('category'));
    }

    // Update Edit Kategori
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', compact('category'));
    }

    // Update: Memperbarui kategori yang ada
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori Berhasil diperbarui.');
    }

    // Delete: Menghapus kategori
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori Berhasil dihapus.');
    }
}
