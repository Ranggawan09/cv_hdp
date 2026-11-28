<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('material_cost', 12, 2)->default(0)->after('price');
            $table->decimal('design_fee', 12, 2)->default(0)->after('material_cost');
        });

        // Set default realistic cost structures for existing products
        $defaults = [
            'Sablon Kaos Cotton Combed 30s'         => ['material_cost' => 38000, 'design_fee' => 7000],
            'Sablon Kaos Polo Lacoste Pique'        => ['material_cost' => 50000, 'design_fee' => 10000],
            'Cetak Banner / Spanduk Flexi 280gr'    => ['material_cost' => 14000, 'design_fee' => 3000],
            'Roll Up Banner 60x160cm Alumunium'     => ['material_cost' => 110000, 'design_fee' => 20000],
            'Cetak Brosur / Flyer A4 Art Paper 150gr' => ['material_cost' => 210000, 'design_fee' => 35000],
            'Sticker Vinyl / Bontax Die Cut'        => ['material_cost' => 8500, 'design_fee' => 2000],
            'Cetak Buku Softcover A5 Bookpaper'     => ['material_cost' => 20000, 'design_fee' => 4000],
            'Sablon Kaos Combed 30s'                => ['material_cost' => 45000, 'design_fee' => 8000],
        ];

        foreach ($defaults as $name => $costs) {
            DB::table('products')
                ->where('name', $name)
                ->update([
                    'material_cost' => $costs['material_cost'],
                    'design_fee'    => $costs['design_fee'],
                ]);
        }

        // Untuk produk lain yang belum diset, gunakan rasio standar: 58% Bahan Pokok, 12% Jasa Desain (Untung ~30%)
        DB::table('products')
            ->where('material_cost', 0)
            ->where('price', '>', 0)
            ->update([
                'material_cost' => DB::raw('ROUND(price * 0.58)'),
                'design_fee'    => DB::raw('ROUND(price * 0.12)'),
            ]);
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['material_cost', 'design_fee']);
        });
    }
};
