<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FonnteWebhookController extends Controller
{
    /**
     * Handle incoming webhook dari Fonnte (Incoming WhatsApp Messages & Auto-Reply).
     */
    public function handle(Request $request, WhatsAppService $whatsAppService): JsonResponse
    {
        // Ambil data payload dari Fonnte (bisa berupa JSON atau form-urlencoded)
        $sender = trim((string) ($request->input('sender') ?: $request->input('phone') ?: $request->input('from') ?: ''));
        $message = trim((string) ($request->input('message') ?: $request->input('text') ?: ''));
        $senderName = trim((string) ($request->input('name') ?: ''));

        Log::info('Fonnte Webhook Diterima:', [
            'sender'  => $sender,
            'name'    => $senderName,
            'message' => $message,
        ]);

        if (empty($sender) || empty($message)) {
            return response()->json(['status' => false, 'message' => 'Sender atau pesan kosong.'], 400);
        }

        // 1. Cek apakah pesan mengandung Nomor Pesanan spesifik (ORD-YYYYMMDD-XXX, #ORD-..., dll)
        $orderNumber = $this->extractOrderNumber($message);
        if ($orderNumber) {
            $order = Order::with(['customer', 'orderItems.product', 'statusHistories'])
                ->where('order_number', $orderNumber)
                ->orWhere('order_number', 'like', "%{$orderNumber}%")
                ->first();

            if ($order) {
                $reply = $this->formatOrderDetailReply($order);
                $this->logAutoReply($sender, $reply);

                return response()->json([
                    'status' => true,
                    'reply'  => $reply,
                ]);
            } else {
                $reply = "Mohon maaf, nomor pesanan *#{$orderNumber}* tidak ditemukan di sistem *CV Hari Dua Putra*.\n\n"
                       . "Silakan periksa kembali nomor pesanan Anda (contoh: `ORD-20261120-001`) atau ketik *STATUS* untuk mencari pesanan berdasarkan nomor WhatsApp ini.";

                $this->logAutoReply($sender, $reply);

                return response()->json([
                    'status' => true,
                    'reply'  => $reply,
                ]);
            }
        }

        // 2. Cek apakah pesan mengonfirmasi bukti transfer / pembayaran dari pelanggan
        if (preg_match('/(bukti\s*(transfer|tf|bayar)|sudah\s*(transfer|tf|bayar|dp)|struk|lampiran\s*transfer)/i', $message)) {
            $phoneVariants = $this->getPhoneVariants($sender);
            $customer = Customer::whereIn('whatsapp', $phoneVariants)->first();
            $orderRef = $customer 
                ? Order::where('customer_id', $customer->id)->latest()->first() 
                : null;

            $noOrderText = $orderRef ? "*#{$orderRef->order_number}*" : "pesanan Anda";

            $reply = "Halo! Terima kasih telah mengirimkan informasi/bukti pembayaran transfer untuk {$noOrderText}. 🙏\n\n"
                   . "📑 *Proses Verifikasi Kasir:*\n"
                   . "Bukti transfer telah kami terima dan saat ini sedang dalam antrean verifikasi mutasi bank oleh kasir toko kami.\n\n"
                   . "⚙️ *Pembaruan Proses Pengerjaan:*\n"
                   . "Sesuai prosedur toko, pesanan baru akan di-update ke tahap *PROSES PENGERJAAN* setelah bukti pembayaran berhasil dikonfirmasi oleh kasir. Begitu diverifikasi, sistem akan otomatis mengirimkan notifikasi update ke WhatsApp ini.\n\n"
                   . "Terima kasih atas kerjasama dan kesabaran Anda!";

            $this->logAutoReply($sender, $reply);

            return response()->json(['status' => true, 'reply' => $reply]);
        }

        // 3. Cek apakah pesan menanyakan tentang order/pesanan berdasarkan nomor WhatsApp pengirim ($sender)
        $isAskingOrder = (bool) preg_match('/\b(pesan|pesanan|order|orderan|status|lacak|track|tracking|progress|progres|cek)\b|sampai\s*mana|sudah\s*(jadi|selesai|beres|dikirim)|kapan\s*(selesai|dikirim|beres)|gimana\s*(pesanan|orderan)/i', $message);
        $phoneVariants = $this->getPhoneVariants($sender);

        $customer = Customer::whereIn('whatsapp', $phoneVariants)->first();

        if ($customer && $isAskingOrder) {
            $orders = Order::where('customer_id', $customer->id)
                ->with(['customer', 'orderItems.product', 'statusHistories'])
                ->latest()
                ->get();

            if ($orders->isNotEmpty()) {
                // Utamakan pesanan yang masih dalam proses pengerjaan (belum selesai)
                $activeOrders = $orders->filter(fn ($o) => $o->status !== Order::STATUS_SELESAI);

                if ($activeOrders->count() === 1) {
                    $reply = $this->formatOrderDetailReply($activeOrders->first(), "Halo *{$customer->name}*, kami mendeteksi pesanan aktif Anda:");
                } elseif ($activeOrders->count() > 1) {
                    $reply = $this->formatMultipleOrdersReply($customer, $activeOrders, true);
                } else {
                    $latestOrder = $orders->first();
                    $reply = $this->formatOrderDetailReply($latestOrder, "Halo *{$customer->name}*, seluruh pesanan Anda sebelumnya telah rampung:");
                }

                $this->logAutoReply($sender, $reply);

                return response()->json([
                    'status' => true,
                    'reply'  => $reply,
                ]);
            }
        }

        // 3. Smart FAQ Intents
        // A. Tanya Katalog & Harga
        if (preg_match('/(katalog|harga|biaya|pricelist|produk|layanan|daftar\s*harga)/i', $message)) {
            $reply = "Halo! Terima kasih atas ketertarikan Anda pada layanan *CV Hari Dua Putra*.\n\n"
                   . "📄 *Layanan & Kategori Produk Percetakan Kami:*\n"
                   . "1. 👕 *Sablon Kaos & Apparel* (Plastisol, DTF, Rubber, Kaos Komunitas/Instansi)\n"
                   . "2. 🚩 *Banner & Spanduk Outdoor/Indoor* (Flexi Korea, Backlite, X-Banner)\n"
                   . "3. 📰 *Brosur, Flyer & Poster* (Art Paper, Folio, Brosur Lipat)\n"
                   . "4. 🏷️ *Stiker & Label Kemasan* (Vinyl Waterproof, Bontax, Kromo)\n"
                   . "5. 📚 *Buku, Kalender & Jilid* (Nota NCR, Buku Kenangan, Kalender Dinding/Meja)\n\n"
                   . "🌐 Lihat katalog lengkap, rincian spesifikasi, dan estimasi harga di:\n"
                   . url('/katalog') . "\n\n"
                   . "Balas pesan ini jika ingin konsultasi kebutuhan sablon atau cetak kustom bersama admin kami!";

            $this->logAutoReply($sender, $reply);

            return response()->json(['status' => true, 'reply' => $reply]);
        }

        // B. Tanya Alamat & Jam Buka Toko
        if (preg_match('/(alamat|lokasi|dimana|jam\s*buka|operasional|buka\s*jam|workshop|toko|tempat)/i', $message)) {
            $reply = "📍 *Alamat & Lokasi Toko CV Hari Dua Putra:*\n\n"
                   . "Jl. Raya Percetakan No. 123, Kabupaten Jombang, Jawa Timur\n\n"
                   . "⏰ *Jam Operasional Toko:*\n"
                   . "• Senin - Sabtu: 08.00 - 17.00 WIB\n"
                   . "• Minggu / Hari Libur: Tutup (Janji Temu / Konsultasi Online)\n\n"
                   . "🚗 *Pengambilan Pesanan:*\n"
                   . "Pesanan yang sudah berstatus *Siap Diambil* dapat diambil langsung di kasir toko kami pada jam operasional di atas.";

            $this->logAutoReply($sender, $reply);

            return response()->json(['status' => true, 'reply' => $reply]);
        }

        // C. Tanya Pembayaran / Rekening
        if (preg_match('/(rekening|transfer|pembayaran|bayar|bank|jatim|dp)/i', $message)) {
            $reply = "💳 *Metode Pembayaran Resmi CV Hari Dua Putra:*\n\n"
                   . "1. 🏧 *Transfer Bank:*\n"
                   . "   • Bank Jatim: *0112837299* (a.n CV HARI DUA PUTRA)\n"
                   . "2. 💵 *Tunai / Cash:*\n"
                   . "   Langsung di kasir toko kami (Uang Muka / DP 50% atau Pelunasan saat pesanan selesai).\n\n"
                   . "Mohon lampirkan foto/file bukti transfer ke chat ini atau unggah di website untuk verifikasi cepat oleh admin kasir kami.";

            $this->logAutoReply($sender, $reply);

            return response()->json(['status' => true, 'reply' => $reply]);
        }

        // 4. Default Interactive Greeting Menu
        $customerGreeting = $customer ? "Halo *{$customer->name}*!" : "Halo!";
        $reply = "{$customerGreeting} Terima kasih telah menghubungi *CV Hari Dua Putra* (Percetakan Offset & Sablon Jombang).\n\n"
               . "🤖 *Layanan Otomatis Asisten Pesanan:*\n"
               . "• Ketik *Nomor Pesanan* (contoh: `ORD-20261120-001`) untuk cek progres real-time.\n"
               . "• Ketik *STATUS* untuk mengecek pesanan Anda berdasarkan nomor WA ini.\n"
               . "• Ketik *KATALOG* untuk melihat produk sablon, banner, brosur, dll.\n"
               . "• Ketik *ALAMAT* untuk jam operasional & lokasi workshop.\n"
               . "• Ketik *BAYAR* untuk info nomor rekening & pembayaran.\n\n"
               . "Pesan Anda juga telah diterima oleh admin kami dan akan segera dibalas langsung oleh Customer Service.";

        $this->logAutoReply($sender, $reply);

        return response()->json([
            'status' => true,
            'reply'  => $reply,
        ]);
    }

    /**
     * Ekstrak nomor pesanan dari string pesan.
     */
    protected function extractOrderNumber(string $message): ?string
    {
        // Format: ORD-YYYYMMDD-XXX, #ORD-YYYYMMDD-XXX, *#ORD-...*, ORD YYYYMMDD XXX, ORD20261122001
        if (preg_match('/ORD[-\s]?([0-9]{8})[-\s]?([0-9]{3,4})/i', $message, $m)) {
            return 'ORD-' . $m[1] . '-' . $m[2];
        }

        // Format bare: YYYYMMDD-XXX atau YYYYMMDD XXX
        if (preg_match('/([0-9]{8})[-\s]?([0-9]{3,4})/', $message, $m)) {
            return 'ORD-' . $m[1] . '-' . $m[2];
        }

        // Format penyebutan singkat: "pesanan 001", "order #001", "no 001"
        if (preg_match('/(?:order|pesanan|no\.?|nomor)\s*[*#]?([0-9]{3,4})\b/i', $message, $m)) {
            $suffix = $m[1];
            $matchedOrder = Order::where('order_number', 'like', "%-{$suffix}")->latest()->first();
            if ($matchedOrder) {
                return $matchedOrder->order_number;
            }
        }

        return null;
    }

    /**
     * Hasilkan variasi format nomor telepon (08xxx, 628xxx, +628xxx).
     */
    protected function getPhoneVariants(string $phone): array
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (empty($clean)) {
            return [];
        }

        $variants = [
            $clean,
            '+' . $clean,
        ];

        if (str_starts_with($clean, '62')) {
            $variants[] = '0' . substr($clean, 2);
            $variants[] = substr($clean, 2);
        } elseif (str_starts_with($clean, '0')) {
            $variants[] = '62' . substr($clean, 1);
            $variants[] = substr($clean, 1);
        }

        return array_unique(array_filter($variants));
    }

    /**
     * Format rincian status pesanan menjadi pesan balasan WhatsApp berbentuk nota digital resmi yang rapi dan profesional.
     */
    protected function formatOrderDetailReply(Order $order, ?string $customHeader = null): string
    {
        $statusList = Order::statusList();
        $statusLabel = $statusList[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status));
        $customerName = $order->customer->name ?? 'Pelanggan';
        $trackingUrl = url('/lacak/' . $order->order_number);
        $orderDateStr = $order->created_at ? $order->created_at->translatedFormat('d M Y, H:i') : now()->translatedFormat('d M Y, H:i');

        $phaseDescriptions = [
            'menunggu_desain' => ['icon' => '⏳', 'desc' => 'Desain dalam antrean / menunggu persetujuan', 'step' => 1],
            'proses_sablon'   => ['icon' => '⚙️', 'desc' => 'Pesanan sedang proses cetak/sablon di toko', 'step' => 2],
            'finishing'       => ['icon' => '✂️', 'desc' => 'Tahap finishing, jahit & quality control', 'step' => 3],
            'siap_diambil'    => ['icon' => '📦', 'desc' => 'Pesanan siap diambil di toko / dipacking', 'step' => 4],
            'dikirim'         => ['icon' => '🚚', 'desc' => 'Pesanan dalam perjalanan kurir ekspedisi/online', 'step' => 5],
            'selesai'         => ['icon' => '✅', 'desc' => 'Pesanan telah selesai & diterima pelanggan', 'step' => 6],
        ];

        $phaseInfo = $phaseDescriptions[$order->status] ?? ['icon' => '📋', 'desc' => $statusLabel, 'step' => 1];
        $stepProgress = ($order->status === 'selesai') ? '100% Selesai (Tahap 6/6)' : "Tahap {$phaseInfo['step']} dari 6";

        $isTransferPending = ($order->payment_method === 'transfer' && is_null($order->payment_confirmed_at));

        $paymentLabel = match ($order->payment_status) {
            'lunas' => '✅ LUNAS',
            'dp'    => '🟡 DP (UANG MUKA)',
            'menunggu_konfirmasi' => '⏳ MENUNGGU KONFIRMASI KASIR',
            default => $isTransferPending ? '⏳ MENUNGGU KONFIRMASI KASIR' : '🔴 BELUM LUNAS',
        };

        if ($isTransferPending) {
            $paymentLabel = '⏳ MENUNGGU KONFIRMASI KASIR';
        } elseif ($order->isPaymentConfirmed() && $order->payment_method === 'transfer') {
            $paymentLabel = ($order->payment_status === 'lunas') ? '✅ LUNAS (Dikonfirmasi Kasir)' : '🟡 DP (UANG MUKA) (Dikonfirmasi Kasir)';
        }

        $paymentMethod = ($order->payment_method === 'cash') ? 'Tunai / Cash (Kasir Toko)' : 'Transfer Bank';

        $itemsSummary = '';
        $idx = 1;
        foreach ($order->orderItems as $item) {
            $name = $item->product->name ?? 'Produk Percetakan';
            $itemSubtotal = $item->price * $item->quantity;
            $itemsSummary .= "{$idx}. *{$name}*\n"
                          . "   • Jumlah   : {$item->quantity} pcs x Rp " . number_format($item->price, 0, ',', '.') . "\n"
                          . "   • Subtotal : Rp " . number_format($itemSubtotal, 0, ',', '.') . "\n";
            if (!empty($item->specification)) {
                $itemsSummary .= "   • Rincian  : {$item->specification}\n";
            }
            $idx++;
        }
        if (empty($itemsSummary)) {
            $itemsSummary = "1. *Produk percetakan kustom*\n";
        }

        $financialBreakdown = "";
        if ($order->payment_status === 'dp' && $order->dp_amount > 0) {
            $financialBreakdown = "• DP Masuk          : Rp " . number_format($order->dp_amount, 0, ',', '.') . "\n"
                                . "• Sisa Tagihan      : Rp " . number_format($order->remaining_amount, 0, ',', '.') . " (dilunasi saat selesai)\n";
        } elseif ($order->payment_status === 'lunas') {
            $financialBreakdown = "• Terbayar          : Rp " . number_format($order->total_amount, 0, ',', '.') . " (Lunas Penuh)\n";
        }

        $latestHistory = $order->statusHistories()->latest()->first();
        $operatorNote = ($latestHistory && !empty($latestHistory->note)) ? "• Catatan Terkini : {$latestHistory->note}\n" : '';

        $productionSection = "";
        if ($isTransferPending) {
            $productionSection = "⚙️ *STATUS PENGERJAAN:*\n"
                               . "• Tahap      : *Menunggu Verifikasi Pembayaran*\n"
                               . "• Keterangan : Bukti transfer Anda sedang diverifikasi kasir toko. Pesanan akan langsung diproses ke tahap *PROSES PENGERJAAN* (sablon/cetak) setelah pembayaran disahkan kasir.\n";
            if (empty($order->payment_proof)) {
                $productionSection .= "⚠️ *Perhatian:* Anda belum melampirkan bukti transfer. Silakan kirim foto bukti transfer ke chat WhatsApp ini agar segera diverifikasi kasir.\n";
            }
        } else {
            $productionSection = "⚙️ *STATUS PENGERJAAN:*\n"
                               . "• Tahap      : *{$phaseInfo['icon']} {$statusLabel}*\n"
                               . "• Keterangan : {$phaseInfo['desc']}\n"
                               . "• Progres    : {$stepProgress}\n"
                               . $operatorNote;
        }

        $greeting = $customHeader ? "{$customHeader}\n\n" : "Halo *{$customerName}*,\n\nBerikut nota status terkini pesanan Anda di *CV Hari Dua Putra*:\n\n";

        return $greeting
             . "🧾 *NOTA STATUS & PROGRES PESANAN*\n"
             . "*CV HARI DUA PUTRA - JOMBANG*\n"
             . "Jl. Raya Percetakan No. 123, Jombang\n"
             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
             . "No. Pesanan : *#{$order->order_number}*\n"
             . "Tanggal     : {$orderDateStr} WIB\n"
             . "Pelanggan   : *{$customerName}*\n"
             . "Metode      : {$paymentMethod}\n"
             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
             . "🛍️ *RINCIAN ITEM PESANAN:*\n"
             . $itemsSummary
             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
             . "💰 *RINCIAN TAGIHAN & PEMBAYARAN:*\n"
             . "• Total Biaya       : *Rp " . number_format($order->total_amount, 0, ',', '.') . "*\n"
             . "• Status Pembayaran : *{$paymentLabel}*\n"
             . $financialBreakdown
             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
             . $productionSection
             . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
             . "🔍 *Pantau Linimasa Live & Invoice:*\n"
             . "{$trackingUrl}\n\n"
             . "Terima kasih telah mempercayakan cetakan Anda kepada *CV Hari Dua Putra*!";
    }

    /**
     * Format daftar beberapa pesanan pelanggan.
     */
    protected function formatMultipleOrdersReply(Customer $customer, $orders, bool $activeOnly = false): string
    {
        $statusList = Order::statusList();
        $title = $activeOnly ? "pesanan aktif" : "riwayat pesanan";

        $reply = "Halo *{$customer->name}*,\n\n"
               . "Ditemukan *{$orders->count()} {$title}* atas nama Anda di *CV Hari Dua Putra*:\n\n";

        $i = 1;
        foreach ($orders as $ord) {
            $statusLabel = $statusList[$ord->status] ?? ucfirst(str_replace('_', ' ', $ord->status));
            $payLabel = match ($ord->payment_status) {
                'lunas' => 'Lunas',
                'dp'    => 'DP',
                default => 'Belum Lunas',
            };
            $firstItem = $ord->orderItems->first();
            $itemName = $firstItem ? ($firstItem->product->name ?? 'Produk') . " ({$firstItem->quantity} pcs)" : 'Custom';

            $reply .= "{$i}. *#{$ord->order_number}*\n"
                    . "   • Item: {$itemName}\n"
                    . "   • Status: *{$statusLabel}*\n"
                    . "   • Total: Rp " . number_format($ord->total_amount, 0, ',', '.') . " ({$payLabel})\n"
                    . "   • Lacak: " . url('/lacak/' . $ord->order_number) . "\n\n";
            $i++;
        }

        $reply .= "💡 *Tips:* Ketikkan nomor pesanan di atas (contoh: `{$orders->first()->order_number}`) untuk melihat rincian lengkapnya.";

        return $reply;
    }

    /**
     * Catat log pengiriman balasan otomatis.
     */
    protected function logAutoReply(string $to, string $reply): void
    {
        Log::info('Fonnte Auto-Reply Dihasilkan:', [
            'to'      => $to,
            'snippet' => substr($reply, 0, 120) . '...',
        ]);
    }
}
