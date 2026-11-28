<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar semua kategori percetakan & sablon dengan pencarian, filter, dan metrik.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('q', ''));
        $sort   = $request->input('sort', 'terbaru');

        $query = Category::with(['products' => function ($q) {
            $q->select('id', 'category_id', 'name', 'price', 'stock')->orderBy('name');
        }])->withCount('products');

        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($sort === 'nama') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'produk_terbanyak') {
            $query->orderBy('products_count', 'desc');
        } elseif ($sort === 'produk_tersedikit') {
            $query->orderBy('products_count', 'asc');
        } elseif ($sort === 'terlama') {
            $query->oldest('id');
        } else {
            // Default: terbaru
            $query->latest('id');
        }

        $categories = $query->paginate(10)->withQueryString();

        // Data Ringkasan Metrik
        $totalCategoriesCount       = Category::count();
        $totalProductsInCategories = Product::count();
        $topCategory               = Category::withCount('products')->orderByDesc('products_count')->first();
        $emptyCategoriesCount      = Category::doesntHave('products')->count();

        return view('admin.categories.index', compact(
            'categories',
            'search',
            'sort',
            'totalCategoriesCount',
            'totalProductsInCategories',
            'topCategory',
            'emptyCategoriesCount'
        ));
    }

    /**
     * Tampilkan form tambah kategori baru.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Simpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
            'name.max'      => 'Nama kategori maksimal 255 karakter.',
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit kategori.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Perbarui data kategori di database.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah digunakan.',
            'name.max'      => 'Nama kategori maksimal 255 karakter.',
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori dari database dengan validasi keterikatan produk.
     */
    public function destroy(Category $category)
    {
        $productsCount = $category->products()->count();
        if ($productsCount > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena masih digunakan oleh {$productsCount} produk di katalog.");
        }

        $categoryName = $category->name;
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', "Kategori '{$categoryName}' berhasil dihapus.");
    }
}
