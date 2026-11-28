<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_shows_four_production_status_cards(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Menunggu Desain');
        $response->assertSee('Proses Sablon');
        $response->assertSee('Finishing');
        $response->assertSee('Siap Ambil');
        $response->assertSee('Fase Produksi &amp; Status Pengerjaan', false);
    }

    public function test_admin_can_filter_orders_by_production_status(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['status' => 'menunggu_desain']));

        $response->assertStatus(200);
        $response->assertSee('Menunggu Desain');
    }

    public function test_admin_can_filter_orders_by_date_preset(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', ['preset' => 'bulan_ini']));

        $response->assertStatus(200);
        $response->assertSee('Bulan Ini');
        $response->assertSee('Periode Tanggal');
    }

    public function test_admin_can_filter_orders_by_custom_date_range(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $startDate = Carbon::today()->subDays(7)->toDateString();
        $endDate   = Carbon::today()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.orders.index', [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Periode Tanggal');
    }

    public function test_admin_can_filter_orders_by_payment_method(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.orders.index', [
            'payment_method' => 'cash',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Tunai di Toko');
    }

    public function test_admin_can_filter_orders_by_year_month_and_day(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $resMonth = $this->actingAs($admin)->get(route('admin.orders.index', [
            'year'  => 2026,
            'month' => 11,
        ]));
        $resMonth->assertStatus(200);
        $resMonth->assertSee('Filter Bulan:');

        $resDay = $this->actingAs($admin)->get(route('admin.orders.index', [
            'day' => '2026-11-23',
        ]));
        $resDay->assertStatus(200);
        $resDay->assertSee('Filter Hari:');
    }

    public function test_admin_can_view_master_products_catalog(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.products.index'));

        $response->assertStatus(200);
        $response->assertSee('Master Produk Percetakan');
        $response->assertSee('Tarif / Harga Jual');
        $response->assertSee('Kapasitas Stok');
        $response->assertDontSee('Biaya Bahan Pokok');
        $response->assertDontSee('Biaya Jasa Desain');
        $response->assertDontSee('Peringkat Terlaris');
    }

    public function test_admin_can_view_and_manage_master_costs_bahan_dan_desain(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $product = \App\Models\Product::first();

        // 1. Verifikasi halaman Master Bahan & Desain (fokus bahan & desain, tanpa kolom Total Modal & Estimasi Untung di tabel)
        $response = $this->actingAs($admin)->get(route('admin.costs.index'));
        $response->assertStatus(200);
        $response->assertSee('Master Biaya Bahan &amp; Desain', false);
        $response->assertSee('Biaya Jasa Desain');
        $response->assertDontSee('Biaya Bahan Pokok');
        $response->assertDontSee('Total Modal (HPP)');
        $response->assertDontSee('Kelola Biaya');
        $response->assertDontSee('Tabel Rincian Biaya Bahan, Desain &amp; Margin Keuntungan', false);

        // 2. Verifikasi update biaya bahan pokok dan jasa desain
        $updateResponse = $this->actingAs($admin)->put(route('admin.costs.update', $product->id), [
            'material_cost' => 48000,
            'design_fee'    => 12000,
        ]);

        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals(48000, $product->material_cost);
        $this->assertEquals(12000, $product->design_fee);
        $this->assertEquals(60000, $product->total_cost);
    }

    public function test_admin_can_filter_products_by_category(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);
        $category = \App\Models\Category::first();

        $response = $this->actingAs($admin)->get(route('admin.products.index', [
            'category_id' => $category->id,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Master Produk Percetakan');
        $response->assertSee($category->name);
    }
}
