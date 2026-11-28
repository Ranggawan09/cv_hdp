<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerDashboardTest extends TestCase
{
    public function test_owner_can_access_owner_dashboard(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Finansial &amp; Performa Omset', false);
        $response->assertSee('Portal Eksekutif &bull; Pimpinan CV Hari Dua Putra', false);
        $response->assertSee('Total Omset Toko');
        $response->assertSee('Omset Bulan Ini');
        $response->assertSee('Tren Pendapatan Bulanan');
        $response->assertSee('Arus Kas &amp; Saluran Bayar', false);
    }

    public function test_admin_cannot_access_owner_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin', 'email' => 'admin@cvhari.dua']);

        $response = $this->actingAs($admin)->get(route('owner.dashboard'));

        // Admin diblokir dari dashboard pemilik toko (403 Forbidden) dengan tampilan ramah & tombol ganti akun
        $response->assertStatus(403);
        $response->assertSee('403');
        $response->assertSee('Akses Ditolak');
        $response->assertSee('Ganti Akun &amp; Login sebagai Pemilik Toko', false);
    }

    public function test_guest_is_redirected_to_login_when_accessing_owner_dashboard(): void
    {
        $response = $this->get(route('owner.dashboard'));

        $response->assertRedirect('/login');
    }

    public function test_owner_login_redirects_to_owner_dashboard(): void
    {
        $owner = User::where('email', 'pemilik@cvhari.dua')->first();
        if (!$owner) {
            $owner = User::create([
                'name'     => 'Pimpinan CV Hari Dua Putra',
                'email'    => 'pemilik@cvhari.dua',
                'password' => bcrypt('password'),
                'role'     => 'owner',
            ]);
        }

        $response = $this->post('/login', [
            'email'    => 'pemilik@cvhari.dua',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($owner);
        $response->assertRedirect('/owner/dashboard');
    }

    public function test_login_page_renders_autofill_owner_and_admin_buttons(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('autofillOwner');
        $response->assertSee('autofillAdmin');
        $response->assertSee('pemilik@cvhari.dua');
        $response->assertSee('admin@cvhari.dua');
        $response->assertSee('Pemilik Toko');
        $response->assertSee('Admin Toko');
    }

    public function test_owner_dashboard_renders_top_products_and_roles_architecture(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('5 Produk Kontributor Omset Terbesar');
        $response->assertSee('Transaksi Finansial Terkini');
    }

    public function test_owner_sidebar_does_not_show_kategori_produk_pelanggan_pesanan(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Omset');
        $response->assertDontSee(route('admin.categories.index'));
        $response->assertDontSee(route('admin.products.index'));
        $response->assertDontSee(route('admin.customers.index'));
        $response->assertDontSee(route('admin.orders.index'));
    }

    public function test_admin_sidebar_still_shows_operational_menus(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin', 'email' => 'admin@cvhari.dua']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee(route('admin.categories.index'));
        $response->assertSee(route('admin.products.index'));
        $response->assertSee(route('admin.customers.index'));
        $response->assertSee(route('admin.orders.index'));
        $response->assertDontSee(route('owner.dashboard'));
    }

    public function test_owner_dashboard_renders_interactive_kpi_modals(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('#modalTotalOmset');
        $response->assertSee('#modalBulanIni');
        $response->assertSee('#modalHariIni');
        $response->assertSee('#modalPiutang');
        $response->assertSee('Rincian Data: Total Omset Toko');
        $response->assertSee('Rincian Data: Tagihan &amp; Piutang Belum Lunas', false);
    }

    public function test_owner_can_filter_best_selling_products_by_month_and_year(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard', [
            'product_year'  => 2026,
            'product_month' => 11,
        ]));

        $response->assertStatus(200);
        $response->assertSee('5 Produk Kontributor Omset Terbesar');
        $response->assertSee('#modalSemuaPeringkatProduk');
    }

    public function test_owner_dashboard_renders_material_cost_design_fee_and_product_profit(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);

        $response = $this->actingAs($owner)->get(route('owner.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Analisis Biaya Pokok, Jasa Desain &amp; Estimasi Keuntungan Toko', false);
        $response->assertSee('Total Bahan Pokok (HPP)');
        $response->assertSee('Total Jasa Desain');
        $response->assertSee('Estimasi Untung Bersih');
        $response->assertSee('Bahan:');
        $response->assertSee('Desain:');
        $response->assertSee('Untung:');
    }

    public function test_owner_can_update_product_material_cost_and_design_fee(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner', 'email' => 'pemilik@cvhari.dua']);
        $product = Product::first();
        if (!$product) {
            $product = Product::create([
                'category_id'   => 1,
                'name'          => 'Test Produk Cetak',
                'price'         => 100000,
                'material_cost' => 50000,
                'design_fee'    => 10000,
                'stock'         => 50,
            ]);
        } else {
            $product->update(['price' => 100000]);
        }

        $response = $this->actingAs($owner)->post(route('owner.products.updateCost', $product), [
            'material_cost' => 45000,
            'design_fee'    => 15000,
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals(45000, (float)$product->material_cost);
        $this->assertEquals(15000, (float)$product->design_fee);
        $this->assertEquals(40000, (float)$product->profit_per_unit);
    }
}
