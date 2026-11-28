<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with CV Hari Dua Putra initial data.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin & Pemilik CV Hari Dua Putra)
        User::updateOrCreate(
            ['email' => 'admin@cvhari.dua'],
            [
                'name' => 'Admin CV Hari Dua Putra',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilik@cvhari.dua'],
            [
                'name' => 'Pimpinan CV Hari Dua Putra',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        // 2. Kategori Produk
        $categoriesData = [
            'Sablon Kaos & Apparel',
            'Cetak Banner & Spanduk Outdoor',
            'Cetak Brosur & Flyer',
            'Sticker Vinyl & Label',
            'Buku, Kalender & Jilid',
        ];

        $categories = [];
        foreach ($categoriesData as $catName) {
            $categories[$catName] = Category::firstOrCreate(['name' => $catName]);
        }

        // 3. Produk Percetakan & Sablon
        $productsData = [
            [
                'category_id'   => $categories['Sablon Kaos & Apparel']->id,
                'name'          => 'Sablon Kaos Cotton Combed 30s',
                'description'   => 'Sablon DTF / Plastisol Full Color berkualitas tinggi dengan bahan kaos adem dan nyaman.',
                'image'         => 'products/catalog_kaos_combed30s.png',
                'price'         => 65000,
                'material_cost' => 38000,
                'design_fee'    => 7000,
                'stock'         => 250,
            ],
            [
                'category_id'   => $categories['Sablon Kaos & Apparel']->id,
                'name'          => 'Sablon Kaos Polo Lacoste Pique',
                'description'   => 'Kaos polo berkerah kombinasi bordir komputer atau sablon plastisol elegan.',
                'image'         => 'products/catalog_kaos_polo.png',
                'price'         => 85000,
                'material_cost' => 50000,
                'design_fee'    => 10000,
                'stock'         => 100,
            ],
            [
                'category_id'   => $categories['Cetak Banner & Spanduk Outdoor']->id,
                'name'          => 'Cetak Banner / Spanduk Flexi 280gr',
                'description'   => 'Bahan flexi china 280gsm cetak high-resolution tahan cuaca hujan dan panas.',
                'image'         => 'products/catalog_spanduk_flexi.png',
                'price'         => 25000,
                'material_cost' => 14000,
                'design_fee'    => 3000,
                'stock'         => 500,
            ],
            [
                'category_id'   => $categories['Cetak Banner & Spanduk Outdoor']->id,
                'name'          => 'Roll Up Banner 60x160cm Alumunium',
                'description'   => 'Standing banner alumunium praktis untuk display promosi event dan pameran.',
                'image'         => 'products/catalog_rollup_banner.png',
                'price'         => 185000,
                'material_cost' => 110000,
                'design_fee'    => 20000,
                'stock'         => 45,
            ],
            [
                'category_id'   => $categories['Cetak Brosur & Flyer']->id,
                'name'          => 'Cetak Brosur / Flyer A4 Art Paper 150gr',
                'description'   => 'Kertas art paper glossy 150gsm full color 2 sisi resolusi tajam (harga per rim).',
                'image'         => 'products/catalog_brosur_flyer.png',
                'price'         => 350000,
                'material_cost' => 210000,
                'design_fee'    => 35000,
                'stock'         => 40,
            ],
            [
                'category_id'   => $categories['Sticker Vinyl & Label']->id,
                'name'          => 'Sticker Vinyl / Bontax Die Cut',
                'description'   => 'Stiker tahan air, anti sobek dengan potongan kiss-cut atau die-cut presisi.',
                'image'         => 'products/catalog_sticker_vinyl.png',
                'price'         => 15000,
                'material_cost' => 8500,
                'design_fee'    => 2000,
                'stock'         => 800,
            ],
            [
                'category_id'   => $categories['Buku, Kalender & Jilid']->id,
                'name'          => 'Cetak Buku Softcover A5 Bookpaper',
                'description'   => 'Jilid lem panas (perfect binding) cover laminasi doff / glossy.',
                'image'         => 'products/catalog_buku_softcover.png',
                'price'         => 35000,
                'material_cost' => 20000,
                'design_fee'    => 4000,
                'stock'         => 150,
            ],
        ];

        $products = [];
        foreach ($productsData as $p) {
            $products[$p['name']] = Product::firstOrCreate(
                ['name' => $p['name']],
                $p
            );
        }

        // 4. Data Pelanggan
        $customersData = [
            [
                'name'     => 'Budi Santoso',
                'whatsapp' => '081234567890',
                'address'  => 'Jl. Merdeka No. 12, Jombang',
            ],
            [
                'name'     => 'Siti Aminah',
                'whatsapp' => '082198765432',
                'address'  => 'Jl. Gus Dur No. 8, Jombang',
            ],
            [
                'name'     => 'Ahmad Dani',
                'whatsapp' => '085612349876',
                'address'  => 'Kec. Peterongan, Jombang',
            ],
            [
                'name'     => 'Dewi Lestari',
                'whatsapp' => '087788990011',
                'address'  => 'Jl. KH Wahid Hasyim No. 44, Jombang',
            ],
        ];

        $customers = [];
        foreach ($customersData as $c) {
            $customers[$c['whatsapp']] = Customer::firstOrCreate(
                ['whatsapp' => $c['whatsapp']],
                $c
            );
        }

        // 5. Contoh Transaksi Pesanan & Riwayat Status
        // Pesanan 1: Sedang Proses Sablon (Budi Santoso)
        $order1 = Order::firstOrCreate(
            ['order_number' => 'ORD-20261102-001'],
            [
                'customer_id'    => $customers['081234567890']->id,
                'total_amount'   => 1560000,
                'status'         => 'proses_sablon',
                'payment_status' => 'lunas',
                'created_at'     => now()->subDays(1),
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order1->id, 'product_id' => $products['Sablon Kaos Cotton Combed 30s']->id],
            [
                'quantity' => 24,
                'price'    => 65000,
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order1->id, 'status' => 'menunggu_desain'],
            [
                'note'       => 'Pesanan diterima sistem, pelanggan mengirimkan file desain sablon kaos.',
                'created_at' => now()->subDays(1)->setTime(9, 0),
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order1->id, 'status' => 'proses_sablon'],
            [
                'note'       => 'Desain disetujui (ACC). Pengerjaan film sablon & sablon DTF dimulai.',
                'created_at' => now()->subHours(5),
            ]
        );

        // Pesanan 2: Siap Diambil (Siti Aminah)
        $order2 = Order::firstOrCreate(
            ['order_number' => 'ORD-20261102-002'],
            [
                'customer_id'    => $customers['082198765432']->id,
                'total_amount'   => 700000,
                'status'         => 'siap_diambil',
                'payment_status' => 'lunas',
                'created_at'     => now()->subDays(2),
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order2->id, 'product_id' => $products['Cetak Brosur / Flyer A4 Art Paper 150gr']->id],
            [
                'quantity' => 2,
                'price'    => 350000,
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order2->id, 'status' => 'menunggu_desain'],
            [
                'note'       => 'Pemesanan brosur 2 rim diterima.',
                'created_at' => now()->subDays(2)->setTime(8, 30),
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order2->id, 'status' => 'proses_sablon'],
            [
                'note'       => 'Pencetakan offset brosur full color sedang berjalan.',
                'created_at' => now()->subDays(1)->setTime(10, 0),
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order2->id, 'status' => 'finishing'],
            [
                'note'       => 'Proses potong presisi & quality control packing brosur.',
                'created_at' => now()->subDays(1)->setTime(16, 0),
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order2->id, 'status' => 'siap_diambil'],
            [
                'note'       => 'Pesanan selesai & siap diambil di workshop CV Hari Dua Putra.',
                'created_at' => now()->subHours(2),
            ]
        );

        // Pesanan 3: Menunggu Desain (Ahmad Dani)
        $order3 = Order::firstOrCreate(
            ['order_number' => 'ORD-20261102-003'],
            [
                'customer_id'    => $customers['085612349876']->id,
                'total_amount'   => 125000,
                'status'         => 'menunggu_desain',
                'payment_status' => 'belum',
                'created_at'     => now()->subHours(3),
            ]
        );

        OrderItem::firstOrCreate(
            ['order_id' => $order3->id, 'product_id' => $products['Cetak Banner / Spanduk Flexi 280gr']->id],
            [
                'quantity' => 5,
                'price'    => 25000,
            ]
        );

        OrderStatusHistory::firstOrCreate(
            ['order_id' => $order3->id, 'status' => 'menunggu_desain'],
            [
                'note'       => 'Pesanan spanduk baru masuk, menunggu revisi draft ukuran teks banner.',
                'created_at' => now()->subHours(3),
            ]
        );
    }
}
