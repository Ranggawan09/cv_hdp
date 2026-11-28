<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'image',
        'price',
        'material_cost',
        'design_fee',
        'stock',
    ];

    /**
     * Tipe casting atribut.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price'         => 'float',
        'material_cost' => 'float',
        'design_fee'    => 'float',
        'stock'         => 'integer',
    ];

    /**
     * Relasi: Product milik satu Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Product memiliki banyak OrderItem.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Hitung total biaya modal pokok (HPP) per pcs = Bahan Pokok + Jasa Desain.
     */
    public function getTotalCostAttribute(): float
    {
        return (float)(($this->material_cost ?? 0) + ($this->design_fee ?? 0));
    }

    /**
     * Hitung keuntungan bersih (laba kotor) per pcs produk.
     * Untung = Harga Jual - (Bahan Pokok + Jasa Desain)
     */
    public function getProfitPerUnitAttribute(): float
    {
        $cost = ($this->material_cost ?? 0) + ($this->design_fee ?? 0);
        return max(0, (float)$this->price - $cost);
    }

    /**
     * Hitung persentase margin keuntungan per unit.
     */
    public function getProfitMarginAttribute(): float
    {
        if ($this->price <= 0) {
            return 0.0;
        }

        return round(($this->profit_per_unit / $this->price) * 100, 1);
    }

    /**
     * Hitung persentase porsi biaya bahan pokok terhadap harga jual.
     */
    public function getMaterialPercentageAttribute(): float
    {
        if ($this->price <= 0) {
            return 0.0;
        }

        return round((($this->material_cost ?? 0) / $this->price) * 100, 1);
    }

    /**
     * Hitung persentase porsi jasa desain terhadap harga jual.
     */
    public function getDesignPercentageAttribute(): float
    {
        if ($this->price <= 0) {
            return 0.0;
        }

        return round((($this->design_fee ?? 0) / $this->price) * 100, 1);
    }
}
