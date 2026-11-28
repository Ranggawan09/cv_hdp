<?php

namespace App\Listeners;

use App\Events\OrderStatusUpdated;
use App\Services\WhatsAppService;

class SendWhatsAppNotification
{
    /**
     * Instance layanan WhatsApp.
     */
    protected WhatsAppService $whatsAppService;

    /**
     * Buat instance listener baru.
     */
    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Tangani event OrderStatusUpdated (Sequence Diagram Update Status Produksi dan WhatsApp).
     */
    public function handle(OrderStatusUpdated $event): void
    {
        $order = $event->order;
        $order->load(['customer', 'statusHistories']);
        $customer = $order->customer;

        if (! $customer || ! $customer->whatsapp) {
            return;
        }

        $statusLabels = $order::statusList();
        $statusLabel  = $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status));

        $paymentLabels = $order::paymentStatusList();
        $paymentLabel  = $paymentLabels[$order->payment_status] ?? strtoupper($order->payment_status);

        $financialDetails = "";
        if ($order->payment_status === 'dp' && $order->dp_amount > 0) {
            $financialDetails = "• DP Masuk          : Rp " . number_format($order->dp_amount, 0, ',', '.') . "\n"
                              . "• Sisa Pelunasan    : Rp " . number_format($order->remaining_amount, 0, ',', '.') . " (dilunasi saat selesai)\n";
        } elseif ($order->payment_status === 'lunas') {
            $financialDetails = "• Total Terbayar    : Rp " . number_format($order->total_amount, 0, ',', '.') . " (Lunas Penuh)\n";
        }

        $latestHistory = $order->statusHistories()->latest('id')->first();
        $catatanText   = ($latestHistory && !empty($latestHistory->note))
            ? "• Catatan Pengerjaan: {$latestHistory->note}\n"
            : "";

        $statusContextMessage = "";
        if ($order->status === 'dikirim') {
            $statusContextMessage = "🚚 *Info Pengiriman:*\nPaket pesanan Anda sedang dalam proses pengiriman kurir/ekspedisi ke alamat tujuan.\n";
        } elseif ($order->status === 'selesai') {
            $statusContextMessage = "🎉 *Pesanan Selesai:*\nTerima kasih banyak atas kepercayaan Anda bermitra dengan CV Hari Dua Putra. Semoga hasil cetakan memuaskan!\n";
        } elseif ($order->status === 'siap_diambil') {
            $statusContextMessage = "🏪 *Info Pengambilan:*\nPesanan telah selesai dipacking dan siap diambil di kasir workshop toko kami.\n";
        }

        $trackingUrl = url('/lacak/' . $order->order_number);
        $updateTime = now()->translatedFormat('d M Y, H:i');

        $message = "🧾 *NOTA PEMBARUAN PROGRES PESANAN*\n"
                 . "*CV HARI DUA PUTRA - JOMBANG*\n"
                 . "Jl. Raya Percetakan No. 123, Jombang\n"
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . "No. Pesanan : *#{$order->order_number}*\n"
                 . "Waktu Update: {$updateTime} WIB\n"
                 . "Pelanggan   : *{$customer->name}*\n"
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . "⚙️ *STATUS PENGERJAAN:*\n"
                 . "• Tahap Produksi    : *{$statusLabel}*\n"
                 . $catatanText
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . "💰 *STATUS PEMBAYARAN:*\n"
                 . "• Status Bayar      : *{$paymentLabel}*\n"
                 . "• Total Order       : Rp " . number_format($order->total_amount, 0, ',', '.') . "\n"
                 . $financialDetails
                 . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                 . (!empty($statusContextMessage) ? $statusContextMessage . "━━━━━━━━━━━━━━━━━━━━━━━━━━\n" : "")
                 . "🔍 *Pantau Linimasa Progres:*\n"
                 . "{$trackingUrl}\n\n"
                 . "Terima kasih telah mempercayakan cetakan Anda kepada CV Hari Dua Putra.";

        $this->whatsAppService->sendText($customer->whatsapp, $message);
    }
}
