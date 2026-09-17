<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(): View
    {
        $categories = Category::all();
        return view('pages.categories.index', compact('categories'));
    }

   // 1. TAMBAH KATEGORI (Cegah nama duplikat)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori ini sudah terdaftar!',
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 2. UPDATE KATEGORI (Abaikan cek unique untuk ID yang sama)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $id,
            'description' => 'nullable|string',
        ], [
            'name.unique' => 'Nama kategori ini sudah digunakan oleh kategori lain!',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

  // 3. HAPUS KATEGORI (Kunci proteksi jika masih dipakai produk)
   public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Cek apakah masih ada produk yang memakai ID kategori ini
        $productCount = Product::where('category_id', $id)->count();

        if ($productCount > 0) {
            return redirect()->back()->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena masih digunakan oleh {$productCount} produk!");
        }

        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}