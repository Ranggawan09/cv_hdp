<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('payment_confirmed_at')->nullable()->after('payment_proof');
            $table->string('payment_confirmed_by', 100)->nullable()->after('payment_confirmed_at');
        });

        // Backfill pesanan historis yang sudah melewati fase menunggu_desain atau sudah lunas/dp
        DB::table('orders')
            ->whereIn('payment_status', ['lunas', 'dp'])
            ->whereNull('payment_confirmed_at')
            ->update([
                'payment_confirmed_at' => DB::raw('created_at'),
                'payment_confirmed_by' => 'Kasir Toko (Migrasi Awal)',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_confirmed_at', 'payment_confirmed_by']);
        });
    }
};
