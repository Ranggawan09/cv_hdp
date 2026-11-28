<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'customer_id',
        'total_amount',
        'status',
        'payment_status',
        'payment_method',
        'payment_type',
        'dp_amount',
        'remaining_amount',
        'payment_proof',
        'payment_confirmed_at',
        'payment_confirmed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payment_confirmed_at' => 'datetime',
        'total_amount'         => 'float',
        'dp_amount'            => 'float',
        'remaining_amount'     => 'float',
    ];

    /**
     * Nilai status pesanan yang tersedia.
     */
    const STATUS_MENUNGGU_DESAIN = 'menunggu_desain';
    const STATUS_PROSES_SABLON = 'proses_sablon';
    const STATUS_FINISHING = 'finishing';
    const STATUS_SIAP_DIAMBIL = 'siap_diambil';
    const STATUS_DIKIRIM = 'dikirim';
    const STATUS_SELESAI = 'selesai';

    /**
     * Nilai status pembayaran yang tersedia.
     */
    const PAYMENT_BELUM = 'belum';
    const PAYMENT_MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    const PAYMENT_DP = 'dp';
    const PAYMENT_LUNAS = 'lunas';

    /**
     * Nilai metode pembayaran yang tersedia.
     */
    const PAYMENT_METHOD_TRANSFER = 'transfer';
    const PAYMENT_METHOD_CASH = 'cash';

    /**
     * Nilai skema pembayaran (DP vs Lunas).
     */
    const PAYMENT_TYPE_DP_50 = 'dp_50';
    const PAYMENT_TYPE_FULL_100 = 'full_100';
    const PAYMENT_TYPE_CASH = 'cash';

    /**
     * Daftar semua status pesanan.
     *
     * @return array<string, string>
     */
    public static function statusList(): array
    {
        return [
            self::STATUS_MENUNGGU_DESAIN => 'Menunggu Desain',
            self::STATUS_PROSES_SABLON   => 'Proses Sablon',
            self::STATUS_FINISHING       => 'Finishing',
            self::STATUS_SIAP_DIAMBIL    => 'Siap Diambil',
            self::STATUS_DIKIRIM         => 'Sedang Dikirim',
            self::STATUS_SELESAI         => 'Selesai',
        ];
    }

    /**
     * Daftar semua status pembayaran.
     *
     * @return array<string, string>
     */
    public static function paymentStatusList(): array
    {
        return [
            self::PAYMENT_BELUM               => 'Belum Lunas',
            self::PAYMENT_MENUNGGU_KONFIRMASI => 'Menunggu Konfirmasi Kasir',
            self::PAYMENT_DP                  => 'DP (Uang Muka Terverifikasi)',
            self::PAYMENT_LUNAS               => 'Lunas',
        ];
    }

    /**
     * Cek apakah pembayaran pesanan telah diverifikasi/dikonfirmasi oleh kasir.
     */
    public function isPaymentConfirmed(): bool
    {
        // Pembayaran tunai di toko otomatis terverifikasi jika berstatus DP/Lunas
        if ($this->payment_method === self::PAYMENT_METHOD_CASH) {
            return in_array($this->payment_status, [self::PAYMENT_DP, self::PAYMENT_LUNAS], true);
        }

        return !is_null($this->payment_confirmed_at);
    }

    /**
     * Cek apakah pesanan masih memerlukan konfirmasi pembayaran oleh kasir sebelum produksi.
     */
    public function needsPaymentConfirmation(): bool
    {
        if ($this->payment_method !== self::PAYMENT_METHOD_TRANSFER) {
            return false;
        }

        return is_null($this->payment_confirmed_at);
    }

    /**
     * Daftar metode pembayaran yang tersedia.
     *
     * @return array<string, string>
     */
    public static function paymentMethodList(): array
    {
        return [
            self::PAYMENT_METHOD_TRANSFER => 'Transfer Bank',
            self::PAYMENT_METHOD_CASH     => 'Tunai / Cash (Kasir Toko)',
        ];
    }

    /**
     * Label metode pembayaran.
     */
    public function getPaymentMethodLabelAttribute(): string
    {
        return self::paymentMethodList()[$this->payment_method] ?? ucfirst($this->payment_method ?? 'transfer');
    }

    /**
     * Label skema pembayaran (DP 50% vs Lunas).
     */
    public function getPaymentTypeLabelAttribute(): string
    {
        return match ($this->payment_type) {
            self::PAYMENT_TYPE_DP_50    => 'Transfer Bank - DP 50% (Uang Muka)',
            self::PAYMENT_TYPE_FULL_100 => 'Transfer Bank - Bayar Lunas (100%)',
            self::PAYMENT_TYPE_CASH     => 'Tunai / Cash (Kasir Toko)',
            default                     => 'Transfer Bank',
        };
    }

    /**
     * Relasi: Order milik satu Customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi: Order memiliki banyak OrderItem.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi: Order memiliki banyak OrderStatusHistory.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }
}
