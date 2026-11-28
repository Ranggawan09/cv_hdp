<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    public function test_admin_can_view_reports_page(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan');
        $response->assertSee('Rekapitulasi Penjualan');
        $response->assertSee('Total Penjualan');
        $response->assertSee('Pembayaran Lunas');
        $response->assertSee('Volume Transaksi');
        $response->assertSee('Dalam Pengerjaan');
        $response->assertSee('Tingkat Pelunasan');
    }

    public function test_admin_can_filter_reports_by_preset(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['preset' => 'bulan_ini']));

        $response->assertStatus(200);
        $response->assertSee('Bulan Ini');
    }

    public function test_admin_can_filter_reports_by_custom_date_range(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $startDate = Carbon::today()->subDays(5)->toDateString();
        $endDate   = Carbon::today()->toDateString();

        $response = $this->actingAs($admin)->get(route('admin.reports.index', [
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Rincian Rekapitulasi Transaksi');
        $response->assertSee('Detail');
    }

    public function test_admin_can_filter_reports_by_payment_status(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', [
            'payment_status' => 'dp',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Rincian Rekapitulasi Transaksi');
    }

    public function test_admin_can_filter_reports_by_year_and_month(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', [
            'year'  => 2026,
            'month' => 11,
        ]));

        $response->assertStatus(200);
        $response->assertSee('Filter Bulan:');
        $response->assertSee('Rincian Rekapitulasi Transaksi');
    }

    public function test_admin_can_filter_reports_by_specific_day(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', [
            'day' => '2026-11-23',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Filter Hari:');
        $response->assertSee('Rincian Rekapitulasi Transaksi');
    }

    public function test_admin_can_view_print_mode(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.reports.index', ['print' => 1]));

        $response->assertStatus(200);
        $response->assertSee('LAPORAN REKAPITULASI TRANSAKSI PENJUALAN');
    }
}
