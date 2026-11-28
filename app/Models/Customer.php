<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'whatsapp',
        'address',
    ];

    /**
     * Relasi: Customer memiliki banyak Order.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
