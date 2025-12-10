<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil semua kategori dengan pagination
        $categories = Category::latest()->paginate(10);
        return view('category.index', compact('categories'));
    }

    // Method create tidak perlu lagi
    public function create()
    {
        abort(404); // Blokir akses langsung ke /category/create
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($request->only('name'));
        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }

    // Method edit tidak perlu lagi
    public function edit(Category $category)
    {
        abort(404); // Blokir akses langsung ke /category/{id}/edit
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($request->only('name'));
        return redirect()->route('category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    }
}
