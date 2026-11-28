<?php

namespace App\Console\Commands;

use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class TestWhatsAppCommand extends Command
{
    /**
     * Nama dan signature command console.
     */
    protected $signature = 'wa:test {phone : Nomor WhatsApp tujuan (contoh: 081234567890)}';

    /**
     * Deskripsi command console.
     */
    protected $description = 'Kirim pesan uji coba WhatsApp via Fonnte Gateway';

    /**
     * Eksekusi command console.
     */
    public function handle(WhatsAppService $whatsAppService): int
    {
        $phone = $this->argument('phone');
        $provider = config('services.whatsapp.provider', 'fonnte');
        $token = config('services.whatsapp.token');

        $this->info("Menyiapkan pengujian WhatsApp Gateway...");
        $this->line("Provider : <comment>{$provider}</comment>");
        $this->line("Tujuan   : <comment>{$phone}</comment>");

        if (empty($token) || in_array($token, ['placeholder_token', 'isi_token_fonnte_disini'])) {
            $this->error("PERINGATAN: WHATSAPP_TOKEN di file .env masih kosong atau belum diisi token Fonnte!");
            $this->line("Silakan masukkan token dari dashboard fonnte.com ke dalam file .env:");
            $this->line("WHATSAPP_TOKEN=token_anda");
            return Command::FAILURE;
        }

        $pesanUji = "Halo! Ini adalah pesan uji coba integrasi WhatsApp API Fonnte dari *CV Hari Dua Putra*.\n\n"
                  . "✅ Integrasi WhatsApp Gateway berhasil aktif dan terhubung dengan website percetakan!";

        $this->info("Mengirim pesan ke {$phone}...");
        $result = $whatsAppService->sendText($phone, $pesanUji);

        if ($result && (isset($result['status']) && $result['status'] === true)) {
            $this->info("BERHASIL! Pesan terkirim ke {$phone}.");
            $this->line("Response Fonnte: " . json_encode($result));
            return Command::SUCCESS;
        }

        $this->error("Gagal mengirim pesan.");
        $this->line("Response: " . json_encode($result));
        $this->line("Periksa apakah device WhatsApp di dashboard fonnte.com sudah berstatus 'Connected' (Scan QR).");
        return Command::FAILURE;
    }
}

