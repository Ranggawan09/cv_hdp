<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Tampilkan data master pelanggan dari pesanan yang berstatus selesai atau pembayaran lunas.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $query = Order::with(['customer', 'orderItems.product'])
            ->where(function ($q) {
                $q->where('status', Order::STATUS_SELESAI)
                  ->orWhere('payment_status', Order::PAYMENT_LUNAS);
            });

        if (!empty($search)) {
            $cleanSearch = ltrim($search, '#');
            $query->where(function ($q) use ($search, $cleanSearch) {
                $q->where('order_number', 'like', "%{$cleanSearch}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('whatsapp', 'like', "%{$search}%");
                  })
                  ->orWhereHas('orderItems.product', function ($pq) use ($search) {
                      $pq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $completedOrders = $query->latest('id')->paginate(10)->withQueryString();
        $customers = $completedOrders; // Compatibility alias

        return view('admin.customers.index', compact('completedOrders', 'customers', 'search'));
    }

    /**
     * Tampilkan form tambah pelanggan baru.
     */
    public function create()
    {
        return view('admin.customers.create');
    }

    /**
     * Simpan pelanggan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20', 'unique:customers,whatsapp'],
            'address'  => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'     => 'Nama pelanggan wajib diisi.',
            'name.max'          => 'Nama pelanggan maksimal 255 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.unique'   => 'Nomor WhatsApp sudah terdaftar.',
            'whatsapp.max'      => 'Nomor WhatsApp maksimal 20 karakter.',
            'address.max'       => 'Alamat maksimal 500 karakter.',
        ]);

        Customer::create($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pelanggan.
     */
    public function show(Customer $customer)
    {
        $customer->load(['orders' => function ($query) {
            $query->latest()->take(10);
        }]);

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Tampilkan form edit pelanggan.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Perbarui data pelanggan di database.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20', 'unique:customers,whatsapp,' . $customer->id],
            'address'  => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'     => 'Nama pelanggan wajib diisi.',
            'name.max'          => 'Nama pelanggan maksimal 255 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.unique'   => 'Nomor WhatsApp sudah terdaftar.',
            'whatsapp.max'      => 'Nomor WhatsApp maksimal 20 karakter.',
            'address.max'       => 'Alamat maksimal 500 karakter.',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus pelanggan dari database.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
