<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    protected WhatsAppService $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Tampilkan halaman ringkasan pesanan & formulir checkout.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return view('customer.checkout', compact('cart', 'subtotal'));
    }

    /**
     * Proses pembuatan pesanan baru dan pengiriman WhatsApp.
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('catalog')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:100'],
            'whatsapp'       => ['required', 'string', 'max:20'],
            'address'        => ['nullable', 'string', 'max:500'],
            'note'           => ['nullable', 'string', 'max:500'],
            'payment_type'   => ['nullable', 'in:dp_50,full_100,cash'],
            'payment_method' => ['nullable', 'in:transfer,cash'],
            'payment_proof'  => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,pdf', 'max:5120'],
        ], [
            'name.required'       => 'Nama pemesan wajib diisi.',
            'whatsapp.required'   => 'Nomor WhatsApp wajib diisi untuk pengiriman notifikasi pelacakan.',
            'payment_type.in'     => 'Pilihan skema pembayaran tidak valid.',
            'payment_proof.mimes' => 'Bukti transfer harus berupa format gambar (JPG, JPEG, PNG, WEBP) atau PDF.',
            'payment_proof.max'   => 'Ukuran berkas bukti transfer maksimal 5 MB.',
        ]);

        // Bersihkan format nomor WA
        $cleanWhatsapp = preg_replace('/[^0-9]/', '', $validated['whatsapp']);
        if (str_starts_with($cleanWhatsapp, '0')) {
            $cleanWhatsapp = '62' . substr($cleanWhatsapp, 1);
        }

        // Tentukan payment_type dan payment_method secara fleksibel
        $paymentType = $request->input('payment_type');
        if (!$paymentType) {
            $method = $request->input('payment_method', 'transfer');
            $paymentType = ($method === 'cash') ? Order::PAYMENT_TYPE_CASH : Order::PAYMENT_TYPE_DP_50;
        }

        $paymentMethod = ($paymentType === Order::PAYMENT_TYPE_CASH) ? Order::PAYMENT_METHOD_CASH : Order::PAYMENT_METHOD_TRANSFER;

        // Upload bukti transfer jika dilampirkan
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
        }

        $order = DB::transaction(function () use ($validated, $cleanWhatsapp, $cart, $paymentType, $paymentMethod, $paymentProofPath) {
            // 1. Cari atau buat data Customer
            $customer = Customer::updateOrCreate(
                ['whatsapp' => $cleanWhatsapp],
                [
                    'name'    => $validated['name'],
                    'address' => $validated['address'] ?? 'Ambil langsung di toko',
                ]
            );

            // 2. Generate nomor pesanan unik: ORD-YYYYMMDD-XXX
            $today = now()->format('Ymd');
            $countToday = Order::where('order_number', 'like', "ORD-{$today}-%")->count();
            $sequence = $countToday + 1;
            $orderNumber = sprintf('ORD-%s-%03d', $today, $sequence);

            while (Order::where('order_number', $orderNumber)->exists()) {
                $sequence++;
                $orderNumber = sprintf('ORD-%s-%03d', $today, $sequence);
            }

            // 3. Hitung total belanja & kalkulasi DP 50% vs Lunas
            $totalAmount = 0;
            foreach ($cart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            if ($paymentType === Order::PAYMENT_TYPE_DP_50) {
                $dpAmount = (float) ceil($totalAmount * 0.5);
                $remainingAmount = $totalAmount - $dpAmount;
                // Untuk pembayaran transfer, status awal adalah Menunggu Konfirmasi Kasir sebelum disahkan
                $paymentStatus = ($paymentMethod === Order::PAYMENT_METHOD_TRANSFER) 
                    ? Order::PAYMENT_MENUNGGU_KONFIRMASI 
                    : Order::PAYMENT_BELUM;
            } elseif ($paymentType === Order::PAYMENT_TYPE_FULL_100) {
                $dpAmount = $totalAmount;
                $remainingAmount = 0;
                $paymentStatus = ($paymentMethod === Order::PAYMENT_METHOD_TRANSFER) 
                    ? Order::PAYMENT_MENUNGGU_KONFIRMASI 
                    : Order::PAYMENT_LUNAS;
            } else {
                $dpAmount = 0;
                $remainingAmount = $totalAmount;
                $paymentStatus = Order::PAYMENT_BELUM;
            }

            // 4. Simpan pesanan utama
            $order = Order::create([
                'order_number'         => $orderNumber,
                'customer_id'          => $customer->id,
                'total_amount'         => $totalAmount,
                'status'               => Order::STATUS_MENUNGGU_DESAIN,
                'payment_status'       => $paymentStatus,
                'payment_method'       => $paymentMethod,
                'payment_type'         => $paymentType,
                'dp_amount'            => $dpAmount,
                'remaining_amount'     => $remainingAmount,
                'payment_proof'        => $paymentProofPath,
                'payment_confirmed_at' => null,
            ]);

            // 5. Simpan item pesanan
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item['product_id'],
                    'quantity'      => $item['quantity'],
                    'price'         => $item['price'],
                    'specification' => $item['specification'] ?? null,
                    'design_file'   => $item['design_file'] ?? null,
                ]);
            }

            // 6. Catat riwayat status awal
            $historyNote = $validated['note'] ?? 'Pesanan baru dibuat via website.';
            if ($paymentMethod === Order::PAYMENT_METHOD_TRANSFER) {
                $historyNote .= ' (Transfer ' . ($paymentType === Order::PAYMENT_TYPE_DP_50 ? 'DP 50%' : 'Lunas') . ' - Menunggu Konfirmasi Kasir sebelum proses pengerjaan).';
            } else {
                $historyNote .= ' (Menunggu verifikasi admin & pemeriksaan desain).';
            }

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => Order::STATUS_MENUNGGU_DESAIN,
                'note'       => $historyNote,
                'created_at' => now(),
            ]);

            return $order;
        });

        // 7. Kirim pesan notifikasi melalui WhatsApp API Gateway (Sesuai Diagram Checkout Pesanan)
        try {
            $adminPhone = config('services.whatsapp.admin_phone', '6288269026186');

            // Susun rincian item pesanan untuk tampilan nota resmi
            $itemsListText = "";
            $idx = 1;
            foreach ($cart as $item) {
                $itemSubtotal = $item['price'] * $item['quantity'];
                $itemsListText .= "{$idx}. *{$item['name']}*\n"
                               . "   • Jumlah   : {$item['quantity']} pcs x Rp " . number_format($item['price'], 0, ',', '.') . "\n"
                               . "   • Subtotal : Rp " . number_format($itemSubtotal, 0, ',', '.') . "\n";
                if (!empty($item['specification'])) {
                    $itemsListText .= "   • Rincian  : {$item['specification']}\n";
                }
                $idx++;
            }

            $hasDesignRequest = false;
            foreach ($cart as $item) {
                if (($item['design_option'] ?? '') === 'request') {
                    $hasDesignRequest = true;
                    break;
                }
            }

            $orderDateStr = $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') : now()->translatedFormat('d M Y, H:i');

            if ($order->payment_method === 'transfer') {
                $paymentMethodLabel = ($order->payment_type === 'dp_50') 
                    ? 'Transfer Bank (DP 50% Uang Muka)' 
                    : 'Transfer Bank (Lunas 100%)';

                $tagihanTransfer = ($order->payment_type === 'dp_50')
                    ? "• Uang Muka (DP 50%) : *Rp " . number_format($order->dp_amount, 0, ',', '.') . "*\n• Sisa Pelunasan      : Rp " . number_format($order->remaining_amount, 0, ',', '.') . " (saat selesai)"
                    : "• Total Transfer (Lunas): *Rp " . number_format($order->total_amount, 0, ',', '.') . "*";

                $designNote = $hasDesignRequest 
                    ? "\n🎨 *Layanan Desain:* Tim desainer kami akan menghubungi Anda untuk koordinasi & preview desain pesanan sebelum dicetak."
                    : "";

                $proofStatusNote = $order->payment_proof 
                    ? "✅ *Bukti Transfer:* Sudah dilampirkan via website (sedang dicek kasir)."
                    : "⚠️ *Bukti Transfer:* Belum dilampirkan. Mohon kirimkan foto bukti transfer ke chat WhatsApp ini atau unggah di link lacak pesanan.";

                // Format Pesan Pelanggan: NOTA DIGITAL & STATUS PEMBAYARAN RESMI (Tanpa Status Produksi)
                $msgCustomer = "🧾 *NOTA PESANAN & INVOICE PEMBAYARAN*\n"
                             . "*CV HARI DUA PUTRA - JOMBANG*\n"
                             . "Jl. Raya Percetakan No. 123, Jombang\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "No. Pesanan : *#{$order->order_number}*\n"
                             . "Tanggal     : {$orderDateStr} WIB\n"
                             . "Pelanggan   : *{$order->customer->name}*\n"
                             . "No. WA      : {$order->customer->whatsapp}\n"
                             . "Metode      : {$paymentMethodLabel}\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🛍️ *RINCIAN ITEM PESANAN:*\n"
                             . $itemsListText
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "💰 *TAGIHAN & STATUS PEMBAYARAN:*\n"
                             . "• Total Pesanan : *Rp " . number_format($order->total_amount, 0, ',', '.') . "*\n"
                             . $tagihanTransfer . "\n\n"
                             . "⏳ *Status Pembayaran:* *MENUNGGU KONFIRMASI KASIR*\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🏦 *REKENING TUJUAN TRANSFER:*\n"
                             . "• Bank        : *Bank Jatim*\n"
                             . "• No Rekening : *0112837299*\n"
                             . "• Atas Nama   : *CV HARI DUA PUTRA*\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "⚠️ *PANDUAN PEMBAYARAN & PROSES:*\n"
                             . "1. Mohon lakukan transfer sesuai nominal tagihan di atas.\n"
                             . "2. {$proofStatusNote}\n"
                             . "3. Bukti transfer Anda akan diverifikasi oleh kasir toko kami. *Setelah dikonfirmasi kasir, pesanan Anda akan langsung diproses ke tahap pengerjaan (sablon/cetak).*"
                             . $designNote . "\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🔍 *Lacak Status & Unduh Nota:*\n"
                             . url('/lacak/' . $order->order_number) . "\n\n"
                             . "Terima kasih atas pesanan Anda di CV Hari Dua Putra!";

                $kasirReminderText = "⚠️ *PERHATIAN KASIR:* Bukti pembayaran transfer harus dikonfirmasi terlebih dahulu di panel admin sebelum pesanan dapat di-update ke proses pengerjaan (sablon/cetak).\n";
            } else {
                $paymentMethodLabel = 'Tunai / Cash (Kasir Toko)';
                $designNote = $hasDesignRequest 
                    ? "\n🎨 *Layanan Desain:* Tim toko kami akan berkoordinasi dengan Anda mengenai desain pesanan."
                    : "";

                // Format Pesan Pelanggan: NOTA PEMESANAN TOKO (BAYAR TUNAI)
                $msgCustomer = "🧾 *NOTA PEMESANAN TOKO (BAYAR TUNAI)*\n"
                             . "*CV HARI DUA PUTRA - JOMBANG*\n"
                             . "Jl. Raya Percetakan No. 123, Jombang\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "No. Pesanan : *#{$order->order_number}*\n"
                             . "Tanggal     : {$orderDateStr} WIB\n"
                             . "Pelanggan   : *{$order->customer->name}*\n"
                             . "No. WA      : {$order->customer->whatsapp}\n"
                             . "Metode      : Tunai / Cash (Di Kasir Toko)\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🛍️ *RINCIAN ITEM PESANAN:*\n"
                             . $itemsListText
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "💰 *RINGKASAN BIAYA:*\n"
                             . "• Total Nilai Pesanan : *Rp " . number_format($order->total_amount, 0, ',', '.') . "*\n"
                             . "• Perkiraan DP 50%    : Rp " . number_format((float) ceil($order->total_amount * 0.5), 0, ',', '.') . "\n"
                             . "• Status Pembayaran   : *Belum Lunas (Bayar di Toko)*\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🏪 *PANDUAN PEMBAYARAN DI TOKO:*\n"
                             . "Silakan datang ke kasir workshop CV Hari Dua Putra (Jl. Raya Percetakan No. 123, Jombang) untuk pembayaran uang muka (DP) agar pesanan Anda dapat segera masuk antrean produksi."
                             . $designNote . "\n"
                             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                             . "🔍 *Lacak Status & Unduh Nota:*\n"
                             . url('/lacak/' . $order->order_number) . "\n\n"
                             . "Terima kasih atas pesanan Anda di CV Hari Dua Putra!";

                $kasirReminderText = "";
            }

            // Pesan notifikasi untuk Kasir & Admin Toko
            $msgAdmin = "🧾 *NOTIFIKASI PESANAN BARU (KASIR & ADMIN)*\n"
                      . "*CV HARI DUA PUTRA - JOMBANG*\n"
                      . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                      . "No. Pesanan : *#{$order->order_number}*\n"
                      . "Tanggal     : {$orderDateStr} WIB\n"
                      . "Pelanggan   : {$order->customer->name} ({$order->customer->whatsapp})\n"
                      . "Total Order : *Rp " . number_format($order->total_amount, 0, ',', '.') . "*\n"
                      . "Metode      : {$paymentMethodLabel}\n"
                      . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                      . "🛍️ *RINCIAN ITEM:*\n"
                      . $itemsListText
                      . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                      . ($order->payment_method === 'transfer' ? ($order->payment_proof ? "📑 *Bukti Transfer:* Sudah dilampirkan pelanggan\n" : "⚠️ *Bukti Transfer:* Belum dilampirkan\n") : "")
                      . $kasirReminderText
                      . ($hasDesignRequest ? "🎨 *Catatan:* Pemesan meminta bantuan pembuatan desain oleh tim toko!\n" : "")
                      . "🔗 *Buka Panel Order:*\n"
                      . url('/admin/orders/' . $order->id);

            // Kirim WhatsApp ke Admin dan Pelanggan
            $this->whatsAppService->sendText($adminPhone, $msgAdmin);
            $this->whatsAppService->sendText($order->customer->whatsapp, $msgCustomer);
        } catch (\Throwable $e) {
            logger()->error('WhatsApp checkout notification error: ' . $e->getMessage());
        }

        // 8. Bersihkan keranjang belanja di session
        session()->forget('cart');

        // 9. Redirect ke halaman berhasil
        return redirect()->route('checkout.success', $order->order_number);
    }

    /**
     * Halaman konfirmasi sukses checkout pesanan.
     */
    public function success(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['customer', 'orderItems.product'])
            ->firstOrFail();

        return view('customer.checkout-success', compact('order'));
    }
}

