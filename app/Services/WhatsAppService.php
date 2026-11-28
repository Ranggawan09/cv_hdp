<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Provider gateway: 'fonnte' atau 'meta'.
     */
    protected string $provider;

    /**
     * Token API WhatsApp (Fonnte Token atau Meta Access Token).
     */
    protected string $token;

    /**
     * ID Nomor Telepon WhatsApp Business (Khusus Meta).
     */
    protected string $phoneId;

    /**
     * Instance HTTP client.
     */
    protected Client $client;

    /**
     * Buat instance WhatsAppService baru.
     */
    public function __construct()
    {
        $this->provider = (string) (config('services.whatsapp.provider') ?? 'fonnte');
        $this->token    = (string) (config('services.whatsapp.token') ?? '');
        $this->phoneId  = (string) (config('services.whatsapp.phone_id') ?? '');
        $this->client   = new Client([
            'timeout' => 30,
            'verify'  => false, // Hindari cURL error 60 SSL certificate di local Windows environment
        ]);
    }

    /**
     * Kirim pesan teks via WhatsApp Gateway.
     *
     * @param string $to   Nomor telepon tujuan (contoh: 081234567890 atau 6281234567890)
     * @param string $text Isi pesan teks
     * @return array|null  Response dari API atau null jika gagal
     */
    public function sendText(string $to, string $text): ?array
    {
        // Bersihkan karakter non-angka dan pastikan format 628
        $cleanTo = preg_replace('/[^0-9]/', '', $to);
        if (str_starts_with($cleanTo, '08')) {
            $cleanTo = '628' . substr($cleanTo, 2);
        }

        // Jika token kosong atau masih placeholder, catat ke log tanpa error
        if (empty($this->token) || in_array($this->token, ['placeholder_token', 'isi_token_fonnte_disini'])) {
            Log::info('Pengiriman WhatsApp ditunda (Token Fonnte belum diisi di .env):', [
                'provider' => $this->provider,
                'target'   => $cleanTo,
                'snippet'  => substr($text, 0, 80) . '...',
            ]);
            return null;
        }

        if ($this->provider === 'meta') {
            return $this->sendViaMeta($cleanTo, $text);
        }

        return $this->sendViaFonnte($cleanTo, $text);
    }

    /**
     * Kirim pesan via Fonnte API Gateway (fonnte.com).
     */
    protected function sendViaFonnte(string $to, string $text): ?array
    {
        try {
            $response = $this->client->post('https://api.fonnte.com/send', [
                'headers' => [
                    'Authorization' => $this->token,
                ],
                'form_params' => [
                    'target'      => $to,
                    'message'     => $text,
                    'countryCode' => '62', // Default kode negara Indonesia
                ],
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
            if (isset($result['status']) && $result['status'] === false) {
                Log::warning('Pengiriman WhatsApp via Fonnte ditolak/gagal:', [
                    'to'     => $to,
                    'reason' => $result['reason'] ?? 'Device tidak terhubung',
                ]);
            } else {
                Log::info('Berhasil memicu kirim WhatsApp via Fonnte:', [
                    'to'       => $to,
                    'response' => $result,
                ]);
            }

            return $result;
        } catch (GuzzleException $e) {
            Log::error('Gagal mengirim pesan WhatsApp via Fonnte:', [
                'to'    => $to,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Cek status koneksi device WhatsApp di gateway (connect / disconnect).
     */
    public function getDeviceStatus(): array
    {
        if (empty($this->token) || in_array($this->token, ['placeholder_token', 'isi_token_fonnte_disini'])) {
            return ['status' => false, 'connected' => false, 'device_status' => 'no_token', 'reason' => 'Token belum dikonfigurasi'];
        }

        if ($this->provider === 'fonnte') {
            try {
                $response = $this->client->post('https://api.fonnte.com/device', [
                    'headers' => [
                        'Authorization' => $this->token,
                    ],
                ]);

                $data = json_decode($response->getBody()->getContents(), true);
                $isConnected = isset($data['device_status']) && $data['device_status'] === 'connect';

                return [
                    'status'        => true,
                    'connected'     => $isConnected,
                    'device'        => $data['device'] ?? null,
                    'device_status' => $data['device_status'] ?? 'disconnect',
                    'quota'         => $data['quota'] ?? 0,
                    'name'          => $data['name'] ?? 'Admin',
                ];
            } catch (\Throwable $e) {
                return ['status' => false, 'connected' => false, 'device_status' => 'error', 'reason' => $e->getMessage()];
            }
        }

        return ['status' => true, 'connected' => true, 'device_status' => 'connect', 'device' => $this->phoneId];
    }

    /**
     * Kirim pesan via Meta WhatsApp Cloud API.
     */
    protected function sendViaMeta(string $to, string $text): ?array
    {
        try {
            $response = $this->client->post("https://graph.facebook.com/v20.0/{$this->phoneId}/messages", [
                'headers' => [
                    'Authorization' => "Bearer {$this->token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'messaging_product' => 'whatsapp',
                    'to'                => $to,
                    'type'              => 'text',
                    'text'              => [
                        'body' => $text,
                    ],
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (GuzzleException $e) {
            Log::error('Gagal mengirim pesan WhatsApp via Meta:', [
                'to'    => $to,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
