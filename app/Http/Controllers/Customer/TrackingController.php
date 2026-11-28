<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    /**
     * Tampilkan halaman pelacakan pesanan dan pencarian pesanan pelanggan (Diagram Lacak Pesanan).
     */
    public function index(Request $request)
    {
        $customerOrders = null;
        $customerInfo   = null;
        $searchQuery    = $request->input('keyword');

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $cleanKeyword = ltrim($keyword, '#');

            // 1. Jika input diawali atau menyerupai format nomor pesanan (ORD-xxxx atau #ORD-xxxx)
            if (preg_match('/^ORD[-\s]?[0-9]{8}[-\s]?[0-9]{3,4}$/i', $cleanKeyword) || str_starts_with(strtoupper($cleanKeyword), 'ORD-')) {
                $orderDirect = Order::where('order_number', strtoupper($cleanKeyword))
                    ->orWhere('order_number', 'like', "%{$cleanKeyword}%")
                    ->first();
                if ($orderDirect) {
                    return redirect()->route('tracking.show', $orderDirect->order_number);
                }
                return redirect()->route('tracking.show', strtoupper($cleanKeyword));
            }

            // 2. Cek apakah ada nomor pesanan yang cocok jika user mengetik angka tanpa "ORD-"
            $orderDirect = Order::where('order_number', 'like', "%{$cleanKeyword}%")->first();
            if ($orderDirect && (str_contains(strtoupper($cleanKeyword), 'ORD') || (is_numeric(str_replace('-', '', $cleanKeyword)) && strlen($cleanKeyword) >= 6))) {
                return redirect()->route('tracking.show', $orderDirect->order_number);
            }

            // 3. Pencarian berdasarkan Nomor WhatsApp atau Nama Pelanggan
            $cleanWa = preg_replace('/[^0-9]/', '', $keyword);
            $phoneVariants = [];
            if (!empty($cleanWa)) {
                $phoneVariants = [$cleanWa];
                if (str_starts_with($cleanWa, '62')) {
                    $phoneVariants[] = '0' . substr($cleanWa, 2);
                } elseif (str_starts_with($cleanWa, '0')) {
                    $phoneVariants[] = '62' . substr($cleanWa, 1);
                }
            }

            $customerQuery = Customer::query();
            if (!empty($phoneVariants)) {
                $customerQuery->where(function ($q) use ($phoneVariants, $keyword) {
                    $q->whereIn('whatsapp', $phoneVariants);
                    foreach ($phoneVariants as $pv) {
                        $q->orWhere('whatsapp', 'like', "%{$pv}%");
                    }
                    $q->orWhere('name', 'like', "%{$keyword}%");
                });
            } else {
                $customerQuery->where('name', 'like', "%{$keyword}%");
            }
            $customer = $customerQuery->first();

            if ($customer) {
                $customerInfo = $customer;
                $customerOrders = Order::where('customer_id', $customer->id)
                    ->with(['orderItems.product', 'statusHistories'])
                    ->latest()
                    ->get();
            } else {
                session()->flash('error', 'Data pesanan dengan nomor pesanan atau nomor WhatsApp "' . $keyword . '" tidak ditemukan.');
            }
        }

        return view('customer.tracking', compact('customerOrders', 'customerInfo', 'searchQuery'));
    }

    /**
     * Tampilkan hasil pelacakan pesanan (ambilStatusPesanan).
     */
    public function show(string $orderNumber)
    {
        // SELECT status dan riwayat status
        $order = Order::where('order_number', $orderNumber)
            ->with(['statusHistories', 'orderItems.product', 'customer'])
            ->first();

        if (!$order) {
            return redirect()
                ->route('tracking.index')
                ->with('error', 'Pesanan dengan nomor "' . $orderNumber . '" tidak ditemukan.');
        }

        return view('customer.track-result', compact('order'));
    }

    /**
     * Unggah bukti transfer susulan melalui halaman pelacakan pesanan.
     */
    public function uploadProof(Request $request, string $orderNumber, \App\Services\WhatsAppService $whatsAppService)
    {
        $order = Order::where('order_number', $orderNumber)->with(['customer'])->firstOrFail();

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:5120'],
        ], [
            'payment_proof.required' => 'Silakan pilih berkas bukti transfer.',
            'payment_proof.mimes'    => 'Format bukti transfer harus berupa JPG, PNG, WEBP, atau PDF.',
            'payment_proof.max'      => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');
        $order->update([
            'payment_proof'  => $path,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
        ]);

        \App\Models\OrderStatusHistory::create([
            'order_id'   => $order->id,
            'status'     => $order->status,
            'note'       => 'Pelanggan telah mengunggah bukti transfer via halaman pelacakan. Menunggu verifikasi & konfirmasi kasir.',
            'created_at' => now(),
        ]);

        try {
            $adminPhone = config('services.whatsapp.admin_phone', '6288269026186');
            $uploadTime = now()->translatedFormat('d M Y, H:i');
            $msg = "🧾 *NOTIFIKASI BUKTI TRANSFER BARU*\n"
                 . "*CV HARI DUA PUTRA - JOMBANG*\n"
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . "No. Pesanan : *#{$order->order_number}*\n"
                 . "Waktu Upload: {$uploadTime} WIB\n"
                 . "Pelanggan   : {$order->customer->name} ({$order->customer->whatsapp})\n"
                 . "Total Order : Rp " . number_format($order->total_amount, 0, ',', '.') . "\n"
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . "⚠️ *PERHATIAN KASIR:*\n"
                 . "Pelanggan baru saja mengunggah bukti transfer via website. Silakan buka panel admin untuk memverifikasi & mengonfirmasi pembayaran agar pengerjaan pesanan dapat diproses:\n"
                 . "🔗 " . url('/admin/orders/' . $order->id);
            $whatsAppService->sendText($adminPhone, $msg);
        } catch (\Throwable $e) {
            logger()->error('Gagal mengirim WA upload bukti transfer: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Bukti transfer berhasil diunggah! Kasir kami akan segera memverifikasi & mengonfirmasi pembayaran Anda.');
    }
}
