<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_type', 50)->default('dp_50')->after('payment_method');
            $table->decimal('dp_amount', 12, 2)->default(0)->after('payment_type');
            $table->decimal('remaining_amount', 12, 2)->default(0)->after('dp_amount');
            $table->string('payment_proof', 255)->nullable()->after('remaining_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'dp_amount', 'remaining_amount', 'payment_proof']);
        });
    }
};
