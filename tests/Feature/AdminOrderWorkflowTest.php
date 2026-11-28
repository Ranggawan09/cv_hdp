<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AdminOrderWorkflowTest extends TestCase
{
    public function test_admin_can_update_order_to_dikirim_and_dp(): void
    {
        Event::fake();

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $customer = Customer::first() ?? Customer::create([
            'name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Wahid Hasyim No. 12, Jombang',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'HDP-TEST-' . time(),
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_status' => Order::PAYMENT_BELUM,
            'total_amount' => 150000,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => Order::STATUS_DIKIRIM,
            'payment_status' => Order::PAYMENT_DP,
            'note' => 'Paket telah diserahkan ke kurir J&T Express',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertEquals(Order::STATUS_DIKIRIM, $order->status);
        $this->assertEquals(Order::PAYMENT_DP, $order->payment_status);

        // Verify tracking page renders online shipping and DP badge
        $trackResponse = $this->get(route('tracking.show', $order->order_number));
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('Sedang Dikirim');
        $trackResponse->assertSee('DP (UANG MUKA)');
    }

    public function test_admin_can_update_order_to_selesai_and_lunas(): void
    {
        Event::fake();

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $customer = Customer::first() ?? Customer::create([
            'name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Wahid Hasyim No. 12, Jombang',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'HDP-TEST-DONE-' . time(),
            'status' => Order::STATUS_DIKIRIM,
            'payment_status' => Order::PAYMENT_DP,
            'total_amount' => 200000,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => Order::STATUS_SELESAI,
            'payment_status' => Order::PAYMENT_LUNAS,
            'note' => 'Pesanan telah diterima pelanggan dan pembayaran lunas.',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertEquals(Order::STATUS_SELESAI, $order->status);
        $this->assertEquals(Order::PAYMENT_LUNAS, $order->payment_status);

        // Verify tracking page renders Selesai and LUNAS badge
        $trackResponse = $this->get(route('tracking.show', $order->order_number));
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('Selesai / Diterima');
        $trackResponse->assertSee('LUNAS');
    }

    public function test_customer_can_checkout_with_transfer_or_cash(): void
    {
        Event::fake();

        $product = \App\Models\Product::first();

        // 1. Checkout with Transfer
        $sessionData = [
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 2,
                    'image' => $product->image,
                ]
            ]
        ];

        $response = $this->withSession($sessionData)->post(route('checkout.store'), [
            'name' => 'Ahmad Dani',
            'whatsapp' => '081234567891',
            'address' => 'Jl. Merdeka No. 5, Jombang',
            'payment_method' => 'transfer',
        ]);

        $response->assertRedirect();
        $orderTransfer = Order::where('customer_id', Customer::where('whatsapp', '6281234567891')->first()->id)->latest()->first();
        $this->assertNotNull($orderTransfer);
        $this->assertEquals('transfer', $orderTransfer->payment_method);

        // 2. Checkout with Cash
        $responseCash = $this->withSession($sessionData)->post(route('checkout.store'), [
            'name' => 'Siti Nurhaliza',
            'whatsapp' => '081234567892',
            'address' => 'Ambil langsung di toko CV Hari Dua Putra',
            'payment_method' => 'cash',
        ]);

        $responseCash->assertRedirect();
        $orderCash = Order::where('customer_id', Customer::where('whatsapp', '6281234567892')->first()->id)->latest()->first();
        $this->assertNotNull($orderCash);
        $this->assertEquals('cash', $orderCash->payment_method);
    }

    public function test_customer_can_checkout_with_dp_50_and_upload_payment_proof(): void
    {
        Event::fake();
        \Illuminate\Support\Facades\Storage::fake('public');

        $product = \App\Models\Product::first();

        $sessionData = [
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => 100000,
                    'quantity' => 2,
                    'image' => $product->image,
                ]
            ]
        ];

        $file = \Illuminate\Http\UploadedFile::fake()->image('bukti_tf.jpg', 600, 600);

        $response = $this->withSession($sessionData)->post(route('checkout.store'), [
            'name' => 'Rizky Pratama',
            'whatsapp' => '081234567899',
            'address' => 'Jl. Pattimura No. 8 Jombang',
            'payment_type' => 'dp_50',
            'payment_proof' => $file,
        ]);

        $response->assertRedirect();
        $order = Order::where('customer_id', Customer::where('whatsapp', '6281234567899')->first()->id)->latest()->first();

        $this->assertNotNull($order);
        $this->assertEquals(Order::PAYMENT_TYPE_DP_50, $order->payment_type);
        $this->assertEquals(Order::PAYMENT_MENUNGGU_KONFIRMASI, $order->payment_status);
        $this->assertNull($order->payment_confirmed_at);
        $this->assertEquals(100000, $order->dp_amount);
        $this->assertEquals(100000, $order->remaining_amount);
        $this->assertNotNull($order->payment_proof);
        \Illuminate\Support\Facades\Storage::disk('public')->assertExists($order->payment_proof);

        // Verify tracking page shows Menunggu Konfirmasi Kasir
        $trackResponse = $this->get(route('tracking.show', $order->order_number));
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('MENUNGGU KONFIRMASI KASIR');

        // Verify Cashier Confirmation
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $confirmResponse = $this->actingAs($admin)->post(route('admin.orders.confirm-payment', $order), [
            'confirmation_type' => 'dp',
            'note' => 'Transfer Bank Jatim terverifikasi.',
        ]);
        $confirmResponse->assertRedirect();
        $order->refresh();
        $this->assertEquals(Order::PAYMENT_DP, $order->payment_status);
        $this->assertNotNull($order->payment_confirmed_at);

        // After confirmed, tracking page shows DP
        $trackResponseAfter = $this->get(route('tracking.show', $order->order_number));
        $trackResponseAfter->assertStatus(200);
        $trackResponseAfter->assertSee('DP (UANG MUKA)');
    }

    public function test_customer_can_checkout_with_full_100(): void
    {
        Event::fake();

        $product = \App\Models\Product::first();

        $sessionData = [
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => 250000,
                    'quantity' => 1,
                    'image' => $product->image,
                ]
            ]
        ];

        $response = $this->withSession($sessionData)->post(route('checkout.store'), [
            'name' => 'Dewi Sartika',
            'whatsapp' => '081234567898',
            'address' => 'Jl. Basuki Rahmat No. 10 Jombang',
            'payment_type' => 'full_100',
        ]);

        $response->assertRedirect();
        $order = Order::where('customer_id', Customer::where('whatsapp', '6281234567898')->first()->id)->latest()->first();

        $this->assertNotNull($order);
        $this->assertEquals(Order::PAYMENT_TYPE_FULL_100, $order->payment_type);
        $this->assertEquals(Order::PAYMENT_MENUNGGU_KONFIRMASI, $order->payment_status);
        $this->assertNull($order->payment_confirmed_at);
        $this->assertEquals(250000, $order->dp_amount);
        $this->assertEquals(0, $order->remaining_amount);
    }

    public function test_production_update_is_blocked_until_transfer_payment_confirmed(): void
    {
        Event::fake();

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $customer = Customer::first() ?? Customer::create([
            'name' => 'Hendro',
            'whatsapp' => '089912345678',
            'address' => 'Jombang',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'ORD-TEST-BLOCK-' . time(),
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'payment_type' => Order::PAYMENT_TYPE_DP_50,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
            'payment_confirmed_at' => null,
            'total_amount' => 300000,
        ]);

        // Attempting to advance to proses_sablon while payment is unconfirmed should be rejected
        $response = $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => Order::STATUS_PROSES_SABLON,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
            'note' => 'Mulai sablon',
        ]);

        $response->assertSessionHasErrors('status');
        $order->refresh();
        $this->assertEquals(Order::STATUS_MENUNGGU_DESAIN, $order->status);

        // But confirming payment (e.g. setting to DP) allows the transition
        $responseSuccess = $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => Order::STATUS_PROSES_SABLON,
            'payment_status' => Order::PAYMENT_DP,
            'note' => 'Pembayaran dikonfirmasi dan sablon dimulai',
        ]);

        $responseSuccess->assertRedirect(route('admin.orders.show', $order));
        $order->refresh();
        $this->assertEquals(Order::STATUS_PROSES_SABLON, $order->status);
        $this->assertEquals(Order::PAYMENT_DP, $order->payment_status);
        $this->assertNotNull($order->payment_confirmed_at);
    }

    public function test_checkout_transfer_whatsapp_message_is_formatted_as_receipt_and_does_not_contain_production_status(): void
    {
        $mockWhatsApp = \Mockery::mock(\App\Services\WhatsAppService::class);
        $this->app->instance(\App\Services\WhatsAppService::class, $mockWhatsApp);

        $customerPhone = '0895' . rand(10000000, 99999999);
        $product = \App\Models\Product::first();

        $sessionData = [
            'cart' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => 75000,
                    'quantity' => 1,
                    'image' => $product->image,
                ]
            ]
        ];

        // Capture customer WhatsApp message
        $capturedCustomerMsg = null;
        $mockWhatsApp->shouldReceive('sendText')
            ->andReturnUsing(function ($to, $msg) use (&$capturedCustomerMsg, $customerPhone) {
                if (str_contains($to, substr($customerPhone, 1))) {
                    $capturedCustomerMsg = $msg;
                }
                return ['status' => true];
            });

        $response = $this->withSession($sessionData)->post(route('checkout.store'), [
            'name' => 'Fajar Pratama',
            'whatsapp' => $customerPhone,
            'address' => 'Jl. Percetakan Jombang',
            'payment_method' => 'transfer',
            'payment_type' => 'dp_50',
        ]);

        $response->assertRedirect();

        $this->assertNotNull($capturedCustomerMsg, 'Pesan WhatsApp pelanggan harus terkirim saat checkout');
        // Validasi: Berformat Nota Digital Resmi
        $this->assertStringContainsString('NOTA PESANAN & INVOICE PEMBAYARAN', $capturedCustomerMsg);
        $this->assertStringContainsString('CV HARI DUA PUTRA', $capturedCustomerMsg);
        $this->assertStringContainsString('RINCIAN ITEM PESANAN', $capturedCustomerMsg);
        $this->assertStringContainsString('MENUNGGU KONFIRMASI KASIR', $capturedCustomerMsg);
        $this->assertStringContainsString('Bank Jatim', $capturedCustomerMsg);
        $this->assertStringContainsString('0112837299', $capturedCustomerMsg);

        // REVISI KRUSIAL: Tidak boleh ada status produksi untuk pemesan yang bayar transfer awal!
        $this->assertStringNotContainsString('Status Produksi', $capturedCustomerMsg);
        $this->assertStringNotContainsString('Menunggu Konfirmasi Desain', $capturedCustomerMsg);
    }

    public function test_cashier_payment_confirmation_sends_official_receipt_whatsapp(): void
    {
        $mockWhatsApp = \Mockery::mock(\App\Services\WhatsAppService::class);
        $this->app->instance(\App\Services\WhatsAppService::class, $mockWhatsApp);

        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $customer = Customer::create([
            'name' => 'Indah Permata',
            'whatsapp' => '087812349999',
            'address' => 'Jombang',
        ]);

        $order = Order::create([
            'customer_id' => $customer->id,
            'order_number' => 'ORD-NOTACONFIRM-' . time(),
            'status' => Order::STATUS_MENUNGGU_DESAIN,
            'payment_method' => Order::PAYMENT_METHOD_TRANSFER,
            'payment_type' => Order::PAYMENT_TYPE_DP_50,
            'payment_status' => Order::PAYMENT_MENUNGGU_KONFIRMASI,
            'payment_confirmed_at' => null,
            'total_amount' => 150000,
            'dp_amount' => 75000,
            'remaining_amount' => 75000,
        ]);

        $capturedReceiptMsg = null;
        $mockWhatsApp->shouldReceive('sendText')
            ->andReturnUsing(function ($to, $msg) use (&$capturedReceiptMsg, $customer) {
                if (str_contains($to, substr($customer->whatsapp, 1))) {
                    $capturedReceiptMsg = $msg;
                }
                return ['status' => true];
            });

        $response = $this->actingAs($admin)->post(route('admin.orders.confirm-payment', $order), [
            'confirmation_type' => 'dp',
            'note' => 'Pembayaran DP telah masuk rekening',
        ]);

        $response->assertRedirect();
        $this->assertNotNull($capturedReceiptMsg, 'Pesan WhatsApp konfirmasi pembayaran kasir harus terkirim');
        $this->assertStringContainsString('BUKTI PENGESAHAN PEMBAYARAN KASIR', $capturedReceiptMsg);
        $this->assertStringContainsString('DP 50% (Uang Muka) TERVERIFIKASI', $capturedReceiptMsg);
        $this->assertStringContainsString('PROSES PENGERJAAN SABLON / CETAK', $capturedReceiptMsg);
        $this->assertStringContainsString($order->order_number, $capturedReceiptMsg);
    }
}
