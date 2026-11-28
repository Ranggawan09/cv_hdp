<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated
{
    use Dispatchable, SerializesModels;

    /**
     * Instance order yang statusnya diperbarui.
     */
    public Order $order;

    /**
     * Buat instance event baru.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }
}
