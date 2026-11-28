<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class CustomerMasterTest extends TestCase
{
    public function test_customer_master_table_displays_only_completed_or_paid_orders(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $category = Category::firstOrCreate(['name' => 'Sablon Kaos'], ['slug' => 'sablon-kaos']);
        $product = Product::firstOrCreate(
            ['name' => 'Sablon Kaos Combed 30s'],
            [
                'category_id' => $category->id,
                'slug' => 'sablon-kaos-combed-30s',
                'price' => 75000,
                'minimum_order' => 1,
            ]
        );

        $customer1 = Customer::create([
            'name' => 'Pelanggan Lunas ' . rand(100, 999),
            'whatsapp' => '0812' . rand(10000000, 99999999),
            'address' => 'Jombang',
        ]);

        $orderLunas = Order::create([
            'customer_id' => $customer1->id,
            'order_number' => 'ORD-LUNAS-' . rand(100, 999),
            'status' => Order::STATUS_PROSES_SABLON,
            'payment_status' => Order::PAYMENT_LUNAS,
            'total_amount' => 150000,
        ]);

        OrderItem::create([
            'order_id' => $orderLunas->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 75000,
            'subtotal' => 150000,
        ]);

        $customer2 = Customer::create([
            'name' => 'Pelanggan Selesai ' . rand(100, 999),
            'whatsapp' => '0813' . rand(10000000, 99999999),
            'address' => 'Jombang',
        ]);

        $orderSelesai = Order::create([
            'customer_id' => $customer2->id,
            'order_number' => 'ORD-SELESAI-' . rand(100, 999),
            'status' => Order::STATUS_SELESAI,
            'payment_status' => Order::PAYMENT_DP,
            'total_amount' => 75000,
        ]);

        OrderItem::create([
            'order_id' => $orderSelesai->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 75000,
            'subtotal' => 75000,
        ]);

        $customer3 = Customer::create([
            'name' => 'Pelanggan Belum Bayar ' . rand(100, 999),
            'whatsapp' => '0814' . rand(10000000, 99999999),
            'address' => 'Jombang',
        ]);

        $orderBelum = Order::create([
            'customer_id' => $customer3->id,
            'order_number' => 'ORD-BELUM-' . rand(100, 999),
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_status' => Order::PAYMENT_BELUM,
            'total_amount' => 75000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customers.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Pelanggan');
        $response->assertSee('No Pemesanan');
        $response->assertSee('Nama Pemesan');
        $response->assertSee('Jumlah Produk yang Dipesan');

        // Harus melihat order lunas dan selesai
        $response->assertSee($orderLunas->order_number);
        $response->assertSee($customer1->name);
        $response->assertSee('2 pcs');

        $response->assertSee($orderSelesai->order_number);
        $response->assertSee($customer2->name);
        $response->assertSee('1 pcs');

        // Tidak boleh melihat order yang belum selesai dan belum lunas
        $response->assertDontSee($orderBelum->order_number);
    }
}
