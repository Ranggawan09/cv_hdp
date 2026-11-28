<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Tampilkan daftar master produk untuk posting dan pengelolaan katalog percetakan & sablon.
     */
    public function index(Request $request)
    {
        $search     = $request->input('q');
        $categoryId = $request->input('category_id');
        $sort       = $request->input('sort', 'terbaru');

        $query = Product::with('category');

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sort === 'nama') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'harga_tertinggi') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'harga_terendah') {
            $query->orderBy('price', 'asc');
        } else {
            // Default: 'terbaru'
            $query->latest('id');
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $totalProductsCount   = Product::count();
        $totalCategoriesCount = $categories->count();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'categoryId',
            'search',
            'sort',
            'totalProductsCount',
            'totalCategoriesCount'
        ));
    }

    /**
     * Tampilkan form tambah produk baru.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Simpan produk baru ke database (tambahProduk).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'price'         => ['required', 'numeric', 'min:0'],
            'material_cost' => ['nullable', 'numeric', 'min:0'],
            'design_fee'    => ['nullable', 'numeric', 'min:0'],
            'stock'         => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required'   => 'Kategori wajib dipilih.',
            'category_id.exists'     => 'Kategori yang dipilih tidak valid.',
            'name.required'          => 'Nama produk wajib diisi.',
            'name.max'               => 'Nama produk maksimal 255 karakter.',
            'image.image'            => 'File harus berupa gambar.',
            'image.mimes'            => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'image.max'              => 'Ukuran gambar maksimal 5 MB.',
            'price.required'         => 'Harga wajib diisi.',
            'price.numeric'          => 'Harga harus berupa angka.',
            'price.min'              => 'Harga tidak boleh kurang dari 0.',
            'material_cost.numeric'  => 'Biaya bahan pokok harus berupa angka.',
            'material_cost.min'      => 'Biaya bahan pokok tidak boleh kurang dari 0.',
            'design_fee.numeric'     => 'Biaya jasa desain harus berupa angka.',
            'design_fee.min'         => 'Biaya jasa desain tidak boleh kurang dari 0.',
            'stock.required'         => 'Stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka bulat.',
            'stock.min'            => 'Stok tidak boleh kurang dari 0.',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $validated['image'] = $file->storeAs('products', $filename, 'public');
        }

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk dan harga baru berhasil disimpan.');
    }

    /**
     * Tampilkan detail produk.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return view('admin.products.show', compact('product'));
    }

    /**
     * Tampilkan form edit produk.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Perbarui data produk dan harga di database (ubahProduk).
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'price'         => ['required', 'numeric', 'min:0'],
            'material_cost' => ['nullable', 'numeric', 'min:0'],
            'design_fee'    => ['nullable', 'numeric', 'min:0'],
            'stock'         => ['required', 'integer', 'min:0'],
        ], [
            'category_id.required'   => 'Kategori wajib dipilih.',
            'category_id.exists'     => 'Kategori yang dipilih tidak valid.',
            'name.required'          => 'Nama produk wajib diisi.',
            'name.max'               => 'Nama produk maksimal 255 karakter.',
            'image.image'            => 'File harus berupa gambar.',
            'image.mimes'            => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'image.max'              => 'Ukuran gambar maksimal 5 MB.',
            'price.required'         => 'Harga wajib diisi.',
            'price.numeric'          => 'Harga harus berupa angka.',
            'price.min'              => 'Harga tidak boleh kurang dari 0.',
            'material_cost.numeric'  => 'Biaya bahan pokok harus berupa angka.',
            'material_cost.min'      => 'Biaya bahan pokok tidak boleh kurang dari 0.',
            'design_fee.numeric'     => 'Biaya jasa desain harus berupa angka.',
            'design_fee.min'         => 'Biaya jasa desain tidak boleh kurang dari 0.',
            'stock.required'         => 'Stok wajib diisi.',
            'stock.integer'        => 'Stok harus berupa angka bulat.',
            'stock.min'            => 'Stok tidak boleh kurang dari 0.',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $validated['image'] = $file->storeAs('products', $filename, 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Perubahan produk dan harga berhasil disimpan ke katalog pelanggan.');
    }

    /**
     * Hapus produk dari database (hapusProduk).
     */
    public function destroy(Product $product)
    {
        // Hapus file gambar jika ada
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus dari sistem.');
    }
}
