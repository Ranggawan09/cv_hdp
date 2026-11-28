<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return view('customer.cart', compact('cart', 'subtotal'));
    }

    /**
     * Tambahkan produk ke keranjang belanja (dengan upload desain atau request bantuan desain).
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity'        => ['required', 'integer', 'min:1'],
            'specification'   => ['nullable', 'string', 'max:1000'],
            'design_option'   => ['nullable', 'string', 'in:upload,request'],
            'design_concept'  => ['nullable', 'string', 'max:1000'],
            'design_file'     => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,ai,cdr,psd,zip', 'max:25600'], // max 25MB
            'reference_file'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,ai,cdr,psd,zip', 'max:25600'], // max 25MB
        ], [
            'quantity.required'     => 'Jumlah pesanan wajib diisi.',
            'quantity.integer'      => 'Jumlah harus berupa angka bulat.',
            'quantity.min'          => 'Jumlah minimal 1.',
            'design_file.mimes'     => 'Format file desain harus berupa JPG, PNG, PDF, AI, CDR, PSD, atau ZIP.',
            'design_file.max'       => 'Ukuran file desain maksimal 25 MB.',
            'reference_file.mimes'  => 'Format file referensi harus berupa JPG, PNG, PDF, AI, CDR, PSD, atau ZIP.',
            'reference_file.max'    => 'Ukuran file referensi maksimal 25 MB.',
        ]);

        $designOption = $request->input('design_option', 'upload');
        $designPath = null;

        if ($designOption === 'upload' && $request->hasFile('design_file')) {
            $file = $request->file('design_file');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $designPath = $file->storeAs('designs', $filename, 'public');
        } elseif ($designOption === 'request' && $request->hasFile('reference_file')) {
            $file = $request->file('reference_file');
            $filename = time() . '_ref_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $designPath = $file->storeAs('designs', $filename, 'public');
        }

        // Susun spesifikasi lengkap dengan penanda bantuan desain
        $specText = $request->input('specification', '');
        $designConcept = $request->input('design_concept');

        if ($designOption === 'request') {
            $designServiceTag = "[Layanan Desain: Bantuan Desain Toko]";
            if (!empty($designConcept)) {
                $designServiceTag .= " Konsep: " . $designConcept;
            }
            $specText = trim($designServiceTag . ($specText ? ' | Spek: ' . $specText : ''));
        }

        $cart = session()->get('cart', []);
        $cartKey = $product->id . '_' . substr(md5($specText . time()), 0, 6);

        $cart[$cartKey] = [
            'key'            => $cartKey,
            'product_id'     => $product->id,
            'name'           => $product->name,
            'category_name'  => $product->category->name ?? 'Percetakan',
            'price'          => (float) $product->price,
            'quantity'       => (int) $request->input('quantity', 1),
            'specification'  => $specText ?: null,
            'design_file'    => $designPath,
            'design_option'  => $designOption,
            'design_concept' => $designConcept,
            'image'          => $product->image,
        ];

        session()->put('cart', $cart);

        if ($request->input('action') === 'checkout' || $request->filled('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->route('cart.index')->with('success', 'Produk "' . $product->name . '" berhasil ditambahkan ke keranjang.');
    }

    /**
     * Perbarui jumlah item di keranjang.
     */
    public function update(Request $request, string $key)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = (int) $request->input('quantity');
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Jumlah barang berhasil diperbarui.');
        }

        return redirect()->route('cart.index')->with('error', 'Item tidak ditemukan di keranjang.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function remove(string $key)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$key])) {
            // Hapus file desain dari disk jika ada
            if (!empty($cart[$key]['design_file']) && Storage::disk('public')->exists($cart[$key]['design_file'])) {
                Storage::disk('public')->delete($cart[$key]['design_file']);
            }

            unset($cart[$key]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        return redirect()->route('cart.index')->with('error', 'Item tidak ditemukan.');
    }

    /**
     * Kosongkan seluruh keranjang.
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}

