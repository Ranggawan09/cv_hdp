<?php

namespace App\Http\Controllers\Admin;

use App\Events\OrderStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Tampilkan daftar semua pesanan.
     */
    public function index(Request $request)
    {
        $preset    = $request->input('preset');
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $day       = $request->input('day');
        $year      = $request->input('year');
        $month     = $request->input('month');

        // Logic filter tanggal berdasarkan Tahun, Bulan, Hari, Range, atau Preset
        if ($day) {
            $startDate = Carbon::parse($day)->toDateString();
            $endDate   = Carbon::parse($day)->toDateString();
            $preset    = null;
        } elseif ($year && $month) {
            $startDate = Carbon::createFromDate((int)$year, (int)$month, 1)->startOfMonth()->toDateString();
            $endDate   = Carbon::createFromDate((int)$year, (int)$month, 1)->endOfMonth()->toDateString();
            $preset    = null;
        } elseif ($year && empty($month)) {
            $startDate = Carbon::createFromDate((int)$year, 1, 1)->startOfYear()->toDateString();
            $endDate   = Carbon::createFromDate((int)$year, 12, 31)->endOfYear()->toDateString();
            $preset    = null;
        } elseif (empty($year) && $month) {
            $currentYear = Carbon::now()->year;
            $startDate   = Carbon::createFromDate($currentYear, (int)$month, 1)->startOfMonth()->toDateString();
            $endDate     = Carbon::createFromDate($currentYear, (int)$month, 1)->endOfMonth()->toDateString();
            $year        = $currentYear;
            $preset      = null;
        } elseif ($preset === 'hari_ini') {
            $startDate = Carbon::today()->toDateString();
            $endDate   = Carbon::today()->toDateString();
        } elseif ($preset === 'kemarin') {
            $startDate = Carbon::yesterday()->toDateString();
            $endDate   = Carbon::yesterday()->toDateString();
        } elseif ($preset === '7_hari') {
            $startDate = Carbon::today()->subDays(6)->toDateString();
            $endDate   = Carbon::today()->toDateString();
        } elseif ($preset === 'bulan_ini') {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->endOfMonth()->toDateString();
            $year      = Carbon::now()->year;
            $month     = Carbon::now()->month;
        } elseif ($preset === 'bulan_lalu') {
            $startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            $year      = Carbon::now()->subMonth()->year;
            $month     = Carbon::now()->subMonth()->month;
        } elseif ($preset === 'tahun_ini') {
            $startDate = Carbon::now()->startOfYear()->toDateString();
            $endDate   = Carbon::now()->endOfYear()->toDateString();
            $year      = Carbon::now()->year;
        }

        // Koleksi daftar tahun yang tersedia
        $dbYears = Order::pluck('created_at')->map(fn($d) => $d ? Carbon::parse($d)->year : null)->filter();
        $availableYears = collect([(int)Carbon::now()->year, (int)Carbon::now()->year - 1])
            ->merge($dbYears)
            ->unique()
            ->sortDesc()
            ->values();

        $query = Order::with(['customer', 'orderItems.product.category', 'statusHistories'])->latest();

        // Filter rentang tanggal jika ditentukan
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('whatsapp', 'like', "%{$search}%");
                  });
            });
        }

        // Hitung jumlah pesanan per fase untuk badge tab filter (disinkronkan dengan periode tanggal jika ada)
        $countQuery = Order::query();
        if ($startDate && $endDate) {
            $countQuery->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $countQuery->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif ($endDate) {
            $countQuery->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $counts = [
            'all'             => (clone $countQuery)->count(),
            'menunggu_desain' => (clone $countQuery)->where('status', Order::STATUS_MENUNGGU_DESAIN)->count(),
            'proses_sablon'   => (clone $countQuery)->where('status', Order::STATUS_PROSES_SABLON)->count(),
            'finishing'       => (clone $countQuery)->where('status', Order::STATUS_FINISHING)->count(),
            'siap_diambil'    => (clone $countQuery)->where('status', Order::STATUS_SIAP_DIAMBIL)->count(),
            'dikirim'         => (clone $countQuery)->where('status', Order::STATUS_DIKIRIM)->count(),
            'selesai'         => (clone $countQuery)->where('status', Order::STATUS_SELESAI)->count(),
        ];

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'counts', 'startDate', 'endDate', 'preset', 'day', 'year', 'month', 'availableYears'));
    }

    /**
     * Tampilkan form buat pesanan baru.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products  = Product::with('category')->orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'products'));
    }

    /**
     * Simpan pesanan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'            => ['required', 'exists:customers,id'],
            'items'                  => ['required', 'array', 'min:1'],
            'items.*.product_id'     => ['required', 'exists:products,id'],
            'items.*.quantity'       => ['required', 'integer', 'min:1'],
        ], [
            'customer_id.required'        => 'Pelanggan wajib dipilih.',
            'customer_id.exists'          => 'Pelanggan yang dipilih tidak valid.',
            'items.required'              => 'Minimal harus ada satu item pesanan.',
            'items.min'                   => 'Minimal harus ada satu item pesanan.',
            'items.*.product_id.required' => 'Produk wajib dipilih.',
            'items.*.product_id.exists'   => 'Produk yang dipilih tidak valid.',
            'items.*.quantity.required'   => 'Jumlah wajib diisi.',
            'items.*.quantity.integer'    => 'Jumlah harus berupa angka bulat.',
            'items.*.quantity.min'        => 'Jumlah minimal 1.',
        ]);

        $order = DB::transaction(function () use ($validated) {
            // Generate nomor pesanan: ORD-YYYYMMDD-XXX
            $today      = now()->format('Ymd');
            $lastOrder  = Order::where('order_number', 'like', "ORD-{$today}-%")
                ->orderByDesc('order_number')
                ->first();

            $sequence = 1;
            if ($lastOrder) {
                $lastSequence = (int) substr($lastOrder->order_number, -3);
                $sequence     = $lastSequence + 1;
            }

            $orderNumber = sprintf('ORD-%s-%03d', $today, $sequence);

            // Buat order
            $order = Order::create([
                'order_number'   => $orderNumber,
                'customer_id'    => $validated['customer_id'],
                'total_amount'   => 0,
                'status'         => Order::STATUS_MENUNGGU_DESAIN,
                'payment_status' => Order::PAYMENT_BELUM,
            ]);

            // Buat item pesanan dan hitung total
            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price   = $product->price;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $price,
                ]);

                $totalAmount += $price * $item['quantity'];
            }

            // Update total amount
            $order->update(['total_amount' => $totalAmount]);

            // Catat riwayat status awal
            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => Order::STATUS_MENUNGGU_DESAIN,
                'note'       => 'Pesanan baru dibuat.',
                'created_at' => now(),
            ]);

            return $order;
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat dengan nomor ' . $order->order_number . '.');
    }

    /**
     * Tampilkan detail pesanan.
     */
    public function show(Order $order)
    {
        $order->load(['orderItems.product', 'customer', 'statusHistories']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Tampilkan form edit status pesanan.
     */
    public function edit(Order $order)
    {
        $order->load('customer');
        $statuses       = Order::statusList();
        $paymentStatuses = Order::paymentStatusList();

        return view('admin.orders.edit', compact('order', 'statuses', 'paymentStatuses'));
    }

    /**
     * Perbarui status dan pembayaran pesanan.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status'         => ['required', 'in:menunggu_desain,proses_sablon,finishing,siap_diambil,dikirim,selesai'],
            'payment_status' => ['required', 'in:belum,menunggu_konfirmasi,dp,lunas'],
            'note'           => ['nullable', 'string', 'max:500'],
        ], [
            'status.required'         => 'Status pesanan wajib dipilih.',
            'status.in'               => 'Status pesanan tidak valid.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in'       => 'Status pembayaran tidak valid.',
            'note.max'                => 'Catatan maksimal 500 karakter.',
        ]);

        $isConfirmingPayment = in_array($validated['payment_status'], [Order::PAYMENT_DP, Order::PAYMENT_LUNAS], true);

        // Validasi aturan bisnis: Pesanan via transfer harus dikonfirmasi kasir sebelum diproses pengerjaannya
        if ($order->payment_method === Order::PAYMENT_METHOD_TRANSFER && is_null($order->payment_confirmed_at)) {
            if (!$isConfirmingPayment && $validated['status'] !== Order::STATUS_MENUNGGU_DESAIN) {
                return back()->withErrors([
                    'status' => 'Pembayaran transfer harus dikonfirmasi terlebih dahulu oleh kasir (pilih status DP atau Lunas) sebelum pesanan dapat di-update ke tahap proses pengerjaan (' . (Order::statusList()[$validated['status']] ?? $validated['status']) . ').',
                ])->withInput();
            }
        }

        $oldStatus = $order->status;
        $oldPaymentStatus = $order->payment_status;
        $wasConfirmed = !is_null($order->payment_confirmed_at);

        $updateData = [
            'status'         => $validated['status'],
            'payment_status' => $validated['payment_status'],
        ];

        // Jika kasir mengesahkan pembayaran pada form ini
        if ($isConfirmingPayment && is_null($order->payment_confirmed_at)) {
            $updateData['payment_confirmed_at'] = now();
            $updateData['payment_confirmed_by'] = auth()->user()->name ?? 'Kasir';
        }

        // Sinkronkan sisa tagihan jika status pembayaran diubah oleh admin
        if ($validated['payment_status'] === Order::PAYMENT_LUNAS) {
            $updateData['remaining_amount'] = 0;
            if ($order->dp_amount == 0 && $order->total_amount > 0) {
                $updateData['dp_amount'] = $order->total_amount;
            }
        } elseif ($validated['payment_status'] === Order::PAYMENT_DP) {
            if ($order->dp_amount == 0 && $order->total_amount > 0) {
                $updateData['dp_amount'] = (float) ceil($order->total_amount * 0.5);
                $updateData['remaining_amount'] = $order->total_amount - $updateData['dp_amount'];
            }
        }

        $order->update($updateData);

        // Catat riwayat perubahan jika status produksi, status pembayaran, atau catatan berubah
        $statusChanged  = ($oldStatus !== $validated['status']);
        $paymentChanged = ($oldPaymentStatus !== $validated['payment_status']);
        $newlyConfirmed = (!$wasConfirmed && $isConfirmingPayment);
        $hasNote        = !empty($validated['note']);

        if ($statusChanged || $paymentChanged || $newlyConfirmed || $hasNote) {
            $historyNote = $validated['note'];
            if (empty($historyNote)) {
                if ($statusChanged && $paymentChanged) {
                    $historyNote = 'Status diperbarui ke ' . (Order::statusList()[$validated['status']] ?? $validated['status']) . ' & Pembayaran: ' . (Order::paymentStatusList()[$validated['payment_status']] ?? $validated['payment_status']) . '.';
                } elseif ($paymentChanged || $newlyConfirmed) {
                    $historyNote = 'Status pembayaran diperbarui ke ' . (Order::paymentStatusList()[$validated['payment_status']] ?? $validated['payment_status']) . ' (Diverifikasi Kasir).';
                } else {
                    $historyNote = 'Status diperbarui ke ' . (Order::statusList()[$validated['status']] ?? $validated['status']) . '.';
                }
            }

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => $validated['status'],
                'note'       => $historyNote,
                'created_at' => now(),
            ]);

            // Dispatch event perubahan status & pembayaran untuk kirim notifikasi WhatsApp otomatis
            OrderStatusUpdated::dispatch($order);
        }

        $statusLabels = Order::statusList();
        $statusText   = $statusLabels[$order->status] ?? $order->status;

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', "Status produksi pesanan #{$order->order_number} berhasil diperbarui ke '{$statusText}'. Notifikasi WhatsApp otomatis telah dikirimkan ke pelanggan ({$order->customer->whatsapp}).");
    }

    /**
     * Konfirmasi pembayaran transfer oleh Kasir / Admin dan beri notifikasi WA ke pelanggan.
     */
    public function confirmPayment(Request $request, Order $order, WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'confirmation_type' => ['required', 'in:dp,lunas'],
            'note'              => ['nullable', 'string', 'max:500'],
        ], [
            'confirmation_type.required' => 'Pilih jenis konfirmasi pembayaran (DP 50% atau Lunas).',
            'confirmation_type.in'       => 'Pilihan jenis konfirmasi tidak valid.',
        ]);

        $type = $validated['confirmation_type'];
        $confirmedBy = auth()->user()->name ?? 'Kasir CV Hari Dua Putra';

        if ($type === 'lunas') {
            $paymentStatus   = Order::PAYMENT_LUNAS;
            $dpAmount        = ($order->dp_amount == 0 && $order->total_amount > 0) ? $order->total_amount : $order->dp_amount;
            $remainingAmount = 0;
            $labelTipe       = 'LUNAS (100%)';
        } else {
            $paymentStatus   = Order::PAYMENT_DP;
            $dpAmount        = ($order->dp_amount > 0) ? $order->dp_amount : (float) ceil($order->total_amount * 0.5);
            $remainingAmount = $order->total_amount - $dpAmount;
            $labelTipe       = 'DP 50% (Uang Muka)';
        }

        $order->update([
            'payment_status'       => $paymentStatus,
            'dp_amount'            => $dpAmount,
            'remaining_amount'     => $remainingAmount,
            'payment_confirmed_at' => now(),
            'payment_confirmed_by' => $confirmedBy,
        ]);

        $historyNote = "Bukti transfer telah diverifikasi & dikonfirmasi oleh Kasir ({$confirmedBy}). Status pembayaran disahkan: {$labelTipe}.";
        if (!empty($validated['note'])) {
            $historyNote .= " Catatan: " . $validated['note'];
        }

        OrderStatusHistory::create([
            'order_id'   => $order->id,
            'status'     => $order->status,
            'note'       => $historyNote,
            'created_at' => now(),
        ]);

        // Kirim WhatsApp pemberitahuan konfirmasi pembayaran ke Pelanggan berbentuk nota resmi kasir
        try {
            if ($order->customer && $order->customer->whatsapp) {
                $detailNominal = ($type === 'dp')
                    ? "• Nilai Masuk (DP 50%) : *Rp " . number_format($dpAmount, 0, ',', '.') . "*\n• Sisa Pelunasan       : Rp " . number_format($remainingAmount, 0, ',', '.') . " (dilunasi saat selesai)"
                    : "• Nilai Masuk (Lunas)   : *Rp " . number_format($order->total_amount, 0, ',', '.') . "* (Terbayar Penuh)";

                $confirmedAtStr = now()->translatedFormat('d M Y, H:i');

                $waMsg = "🧾 *BUKTI PENGESAHAN PEMBAYARAN KASIR*\n"
                       . "*CV HARI DUA PUTRA - JOMBANG*\n"
                       . "Jl. Raya Percetakan No. 123, Jombang\n"
                       . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                       . "No. Pesanan  : *#{$order->order_number}*\n"
                       . "Pelanggan    : *{$order->customer->name}*\n"
                       . "Diverifikasi : {$confirmedBy}\n"
                       . "Waktu        : {$confirmedAtStr} WIB\n"
                       . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                       . "💰 *PENGESAHAN STATUS PEMBAYARAN:*\n"
                       . "• Status Bayar : *{$labelTipe} TERVERIFIKASI* ✅\n"
                       . "• Total Order  : Rp " . number_format($order->total_amount, 0, ',', '.') . "\n"
                       . $detailNominal . "\n"
                       . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                       . "⚙️ *PROSES PENGERJAAN:*\n"
                       . "Bukti transfer telah berhasil diverifikasi oleh kasir toko kami. Pesanan Anda kini resmi masuk ke tahap *PROSES PENGERJAAN SABLON / CETAK*.\n"
                       . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                       . "🔍 *Pantau Linimasa Progres:*\n"
                       . url('/lacak/' . $order->order_number) . "\n\n"
                       . "Terima kasih atas pembayaran Anda kepada CV Hari Dua Putra!";
                $res = $whatsAppService->sendText($order->customer->whatsapp, $waMsg);
                if (is_array($res) && isset($res['status']) && $res['status'] === false) {
                    $waStatusNote = " Namun perhatian: Pesan WhatsApp belum terkirim ke pelanggan karena koneksi WhatsApp toko di Fonnte sedang terputus (Disconnect: " . ($res['reason'] ?? 'device disconnected') . "). Silakan scan ulang QR Code toko di Fonnte.";
                } else {
                    $waStatusNote = " Notifikasi WhatsApp otomatis telah dikirimkan ke pelanggan ({$order->customer->whatsapp}).";
                }
            }
        } catch (\Throwable $e) {
            logger()->error('Gagal mengirim WA konfirmasi pembayaran: ' . $e->getMessage());
            $waStatusNote = " (Notifikasi WA gagal: " . $e->getMessage() . ")";
        }

        $flashType = (!empty($waStatusNote) && str_contains($waStatusNote, 'Namun perhatian')) ? 'warning' : 'success';

        return redirect()->back()->with($flashType, "Pembayaran transfer pesanan #{$order->order_number} berhasil dikonfirmasi sebagai {$labelTipe}.{$waStatusNote}");
    }

    /**
     * Hapus pesanan dari database.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
