<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Ubah orders.status dan orders.payment_status menjadi VARCHAR agar mendukung status pengiriman online & DP
        DB::statement("ALTER TABLE orders MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'menunggu_desain'");
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status VARCHAR(50) NOT NULL DEFAULT 'belum'");
        DB::statement("ALTER TABLE order_status_histories MODIFY COLUMN status VARCHAR(50) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('menunggu_desain','proses_sablon','finishing','siap_diambil') NOT NULL DEFAULT 'menunggu_desain'");
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_status ENUM('belum','lunas') NOT NULL DEFAULT 'belum'");
        DB::statement("ALTER TABLE order_status_histories MODIFY COLUMN status ENUM('menunggu_desain','proses_sablon','finishing','siap_diambil') NOT NULL");
    }
};
