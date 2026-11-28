<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Tampilkan katalog produk untuk pelanggan dengan fitur pencarian dan filter kategori.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Pencarian kata kunci (SELECT produk WHERE nama LIKE kataKunci)
        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Sorting produk
        $sort = $request->input('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $categories = Category::withCount('products')->get();
        $products   = $query->paginate(12)->withQueryString();
        $searchKey  = $request->input('q');
        $activeCat  = $request->input('category');

        return view('customer.catalog', compact('products', 'categories', 'searchKey', 'activeCat', 'sort'));
    }

    /**
     * Tampilkan halaman detail produk beserta formulir pemesanan & unggah desain.
     */
    public function show(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(3)
            ->get();

        return view('customer.product-detail', compact('product', 'relatedProducts'));
    }
}
