<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Tests\TestCase;

class FonnteWebhookAutoReplyTest extends TestCase
{
    public function test_it_automatically_answers_when_customer_inquires_with_order_number(): void
    {
        $uniquePhone = '0882' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Ahmad Dahlan',
            'whatsapp' => $uniquePhone,
            'address' => 'Jl. Patimura No. 45, Jombang',
        ]);

        $category = Category::firstOrCreate(['name' => 'Sablon Kaos'], ['slug' => 'sablon-kaos']);
        $product = Product::firstOrCreate(
            ['name' => 'Sablon Kaos Combed 30s'],
            [
                'category_id' => $category->id,
                'slug' => 'sablon-kaos-combed-30s',
                'description' => 'Sablon kaos kualitas premium',
                'price' => 75000,
                'minimum_order' => 12,
            ]
        );

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        while (Order::where('order_number', $orderNum)->exists()) {
            $orderNum = 'ORD-20261120-' . rand(100, 999);
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_PROSES_SABLON,
            'payment_status' => Order::PAYMENT_DP,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'payment_confirmed_at' => now(),
            'total_amount' => 900000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 12,
            'price' => 75000,
            'subtotal' => 900000,
            'specification' => 'Warna Hitam, Ukuran L',
        ]);

        $response = $this->postJson(route('fonnte.webhook'), [
            'sender' => $uniquePhone,
            'message' => "Halo admin, tolong cek pesanan saya {$orderNum} sudah sampai tahap apa?",
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => true]);

        $reply = $response->json('reply');
        $this->assertStringContainsString('Ahmad Dahlan', $reply);
        $this->assertStringContainsString('#' . $orderNum, $reply);
        $this->assertStringContainsString('Proses Sablon', $reply);
        $this->assertStringContainsString('DP (UANG MUKA)', $reply);
        $this->assertStringContainsString('Sablon Kaos Combed 30s', $reply);
        $this->assertStringContainsString('/lacak/' . $orderNum, $reply);
    }

    public function test_it_automatically_answers_when_customer_asks_without_order_number_using_phone_number(): void
    {
        $uniquePhone = '0812' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Siti Nurhaliza',
            'whatsapp' => $uniquePhone,
            'address' => 'Jl. Merdeka No. 8, Jombang',
        ]);

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        while (Order::where('order_number', $orderNum)->exists()) {
            $orderNum = 'ORD-20261120-' . rand(100, 999);
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_FINISHING,
            'payment_status' => Order::PAYMENT_LUNAS,
            'payment_method' => Order::PAYMENT_METHOD_CASH,
            'total_amount' => 350000,
        ]);

        // Customer sends inquiry using international prefix 628...
        $internationalPhone = '62' . substr($uniquePhone, 1);
        $response = $this->postJson(route('fonnte.webhook'), [
            'sender' => $internationalPhone,
            'message' => 'Halo mau tanya orderan saya sudah selesai belum ya?',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => true]);

        $reply = $response->json('reply');
        $this->assertStringContainsString('Siti Nurhaliza', $reply);
        $this->assertStringContainsString('#' . $orderNum, $reply);
        $this->assertStringContainsString('Finishing', $reply);
        $this->assertStringContainsString('LUNAS', $reply);
        $this->assertStringContainsString('Tunai / Cash (Kasir Toko)', $reply);
    }

    public function test_it_answers_faq_intents_correctly(): void
    {
        // 1. Katalog & Harga
        $response1 = $this->postJson(route('fonnte.webhook'), [
            'sender' => '0812' . rand(10000000, 99999999),
            'message' => 'Bisa minta info katalog produk dan estimasi harga cetak?',
        ]);
        $response1->assertStatus(200);
        $this->assertStringContainsString('katalog', strtolower($response1->json('reply')));
        $this->assertStringContainsString('Sablon Kaos', $response1->json('reply'));

        // 2. Alamat Workshop
        $response2 = $this->postJson(route('fonnte.webhook'), [
            'sender' => '0812' . rand(10000000, 99999999),
            'message' => 'Lokasi workshop CV Hari Dua Putra dimana ya? Jam berapa buka?',
        ]);
        $response2->assertStatus(200);
        $this->assertStringContainsString('Jl. Raya Percetakan No. 123', $response2->json('reply'));
        $this->assertStringContainsString('08.00 - 17.00 WIB', $response2->json('reply'));

        // 3. Rekening Pembayaran
        $response3 = $this->postJson(route('fonnte.webhook'), [
            'sender' => '0812' . rand(10000000, 99999999),
            'message' => 'Nomor rekening transfer apa saja?',
        ]);
        $response3->assertStatus(200);
        $this->assertStringContainsString('Bank Jatim', $response3->json('reply'));
        $this->assertStringContainsString('0112837299', $response3->json('reply'));
    }

    public function test_tracking_search_resolves_hashtags_and_phone_numbers(): void
    {
        $uniquePhone = '0877' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Bambang Sudirman',
            'whatsapp' => $uniquePhone,
            'address' => 'Jombang',
        ]);

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        while (Order::where('order_number', $orderNum)->exists()) {
            $orderNum = 'ORD-20261120-' . rand(100, 999);
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_SIAP_DIAMBIL,
            'payment_status' => Order::PAYMENT_LUNAS,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'total_amount' => 500000,
        ]);

        // 1. Search with hashtag prefix #ORD-...
        $response1 = $this->get(route('tracking', ['keyword' => '#' . $orderNum]));
        $response1->assertRedirect(route('tracking.show', $orderNum));

        // 2. Search with phone number
        $response2 = $this->get(route('tracking', ['keyword' => $uniquePhone]));
        $response2->assertStatus(200);
        $response2->assertSee($orderNum);
        $response2->assertSee('Bambang Sudirman');
    }

    public function test_it_handles_prefilled_whatsapp_inquiry_with_order_number(): void
    {
        $uniquePhone = '0858' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Dewi Sartika',
            'whatsapp' => $uniquePhone,
            'address' => 'Jl. Pahlawan No. 12',
        ]);

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        while (Order::where('order_number', $orderNum)->exists()) {
            $orderNum = 'ORD-20261120-' . rand(100, 999);
        }

        Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_status' => Order::PAYMENT_BELUM,
            'payment_method' => Order::PAYMENT_METHOD_CASH,
            'total_amount' => 150000,
        ]);

        // Standard prefilled template from website
        $message = "Halo CV Hari Dua Putra, saya mau tanya update progres pesanan saya dengan No. Order #{$orderNum}. Terima kasih!";

        $response = $this->postJson(route('fonnte.webhook'), [
            'sender' => $uniquePhone,
            'message' => $message,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => true]);

        $reply = $response->json('reply');
        $this->assertStringContainsString('Dewi Sartika', $reply);
        $this->assertStringContainsString('#' . $orderNum, $reply);
        $this->assertStringContainsString('Menunggu Desain', $reply);
    }

    public function test_chatbot_reminds_customer_about_cashier_payment_confirmation(): void
    {
        $uniquePhone = '0878' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Fajar Pratama',
            'whatsapp' => $uniquePhone,
            'address' => 'Jl. Pattimura No. 20',
        ]);

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        while (Order::where('order_number', $orderNum)->exists()) {
            $orderNum = 'ORD-20261120-' . rand(100, 999);
        }

        Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'payment_type' => Order::PAYMENT_TYPE_DP_50,
            'payment_confirmed_at' => null,
            'total_amount' => 200000,
        ]);

        $response = $this->postJson(route('fonnte.webhook'), [
            'sender' => $uniquePhone,
            'message' => "Halo admin, cek status pesanan #{$orderNum}",
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $this->assertStringContainsString('MENUNGGU KONFIRMASI KASIR', $reply);
        $this->assertStringContainsString('PROSES PENGERJAAN', $reply);
    }

    public function test_chatbot_handles_payment_proof_submission_message(): void
    {
        $uniquePhone = '0813' . rand(10000000, 99999999);
        $customer = Customer::create([
            'name' => 'Rina Gunawan',
            'whatsapp' => $uniquePhone,
            'address' => 'Jombang',
        ]);

        $orderNum = 'ORD-20261120-' . rand(100, 999);
        Order::create([
            'customer_id' => $customer->id,
            'order_number' => $orderNum,
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'total_amount' => 150000,
        ]);

        $response = $this->postJson(route('fonnte.webhook'), [
            'sender' => $uniquePhone,
            'message' => 'Halo admin, ini bukti transfer DP saya untuk pesanan baru ya.',
        ]);

        $response->assertStatus(200);
        $reply = $response->json('reply');
        $this->assertStringContainsString('Bukti transfer telah kami terima', $reply);
        $this->assertStringContainsString('PROSES PENGERJAAN', $reply);
    }
}
