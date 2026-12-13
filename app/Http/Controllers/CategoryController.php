<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori
    public function index()
    {
        $categories = Category::latest()->get();
        return view('categories.index', compact('categories'));
    }

    // Menampilkan form tambah
    public function create()
    {
        return view('categories.form', ['category' => new Category]);
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori ditambahkan.');
    }

    // Menampilkan form ubah
    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    // Menyimpan perubahan
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori diubah.');
    }

    // Menghapus data
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori dihapus.');
    }
}