<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductCostController extends Controller
{
    /**
     * Tampilkan master biaya bahan pokok, biaya jasa desain, dan margin keuntungan produk.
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
        } elseif ($sort === 'desain_tertinggi') {
            $query->orderBy('design_fee', 'desc');
        } elseif ($sort === 'desain_terendah') {
            $query->orderBy('design_fee', 'asc');
        } elseif ($sort === 'harga_tertinggi') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest('id');
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $allProducts = Product::all();
        $totalProductsCount = $allProducts->count();
        $avgMaterialCost = $allProducts->avg('material_cost') ?? 0;
        $avgDesignFee = $allProducts->avg('design_fee') ?? 0;
        $avgTotalCost = $avgMaterialCost + $avgDesignFee;
        $avgProfit = $allProducts->map(fn($p) => $p->profit_per_unit)->avg() ?? 0;

        return view('admin.costs.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'sort',
            'totalProductsCount',
            'avgMaterialCost',
            'avgDesignFee',
            'avgTotalCost',
            'avgProfit'
        ));
    }

    /**
     * Perbarui biaya bahan pokok dan biaya jasa desain untuk produk tertentu.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'material_cost' => ['required', 'numeric', 'min:0'],
            'design_fee'    => ['required', 'numeric', 'min:0'],
        ], [
            'material_cost.required' => 'Biaya bahan pokok wajib diisi.',
            'material_cost.numeric'  => 'Biaya bahan pokok harus berupa angka.',
            'material_cost.min'      => 'Biaya bahan pokok minimal Rp 0.',
            'design_fee.required'    => 'Biaya jasa desain wajib diisi.',
            'design_fee.numeric'     => 'Biaya jasa desain harus berupa angka.',
            'design_fee.min'         => 'Biaya jasa desain minimal Rp 0.',
        ]);

        $product->update([
            'material_cost' => $validated['material_cost'],
            'design_fee'    => $validated['design_fee'],
        ]);

        return redirect()->back()->with('success', "Biaya bahan pokok dan jasa desain untuk produk '{$product->name}' berhasil diperbarui.");
    }
}
