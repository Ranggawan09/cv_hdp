<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OwnerDashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard eksekutif Pemilik Toko untuk monitoring omset & performa finansial.
     */
    public function index(Request $request)
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();
        $startOfYear = $now->copy()->startOfYear();

        // 1. Metrik Omset Keseluruhan & Status Pembayaran
        $totalOrders = Order::count();
        $totalRevenue = (float) Order::sum('total_amount');
        $lunasRevenue = (float) Order::where('payment_status', Order::PAYMENT_LUNAS)->sum('total_amount');
        $dpRevenue = (float) Order::where('payment_status', Order::PAYMENT_DP)->sum('total_amount');
        $unpaidRevenue = (float) Order::whereIn('payment_status', [Order::PAYMENT_BELUM, Order::PAYMENT_MENUNGGU_KONFIRMASI])->sum('total_amount');

        $lunasOrdersCount = Order::where('payment_status', Order::PAYMENT_LUNAS)->count();
        $dpOrdersCount = Order::where('payment_status', Order::PAYMENT_DP)->count();
        $unpaidOrdersCount = Order::whereIn('payment_status', [Order::PAYMENT_BELUM, Order::PAYMENT_MENUNGGU_KONFIRMASI])->count();

        // 2. Metrik Periode Berjalan (Hari Ini, Bulan Ini, Tahun Ini)
        $todayRevenue = (float) Order::whereDate('created_at', $today)->sum('total_amount');
        $yesterdayRevenue = (float) Order::whereDate('created_at', $yesterday)->sum('total_amount');
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();

        $thisMonthRevenue = (float) Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_amount');
        $lastMonthRevenue = (float) Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total_amount');
        $thisMonthOrdersCount = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count();

        $thisYearRevenue = (float) Order::where('created_at', '>=', $startOfYear)->sum('total_amount');
        $thisYearOrdersCount = Order::where('created_at', '>=', $startOfYear)->count();

        // Persentase Pertumbuhan Bulan Ini vs Bulan Lalu
        $monthGrowthPercent = 0;
        if ($lastMonthRevenue > 0) {
            $monthGrowthPercent = round((($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1);
        } elseif ($thisMonthRevenue > 0) {
            $monthGrowthPercent = 100;
        }

        // Rata-rata Nilai Pesanan (Average Order Value / AOV)
        $averageOrderValue = $totalOrders > 0 ? round($totalRevenue / $totalOrders) : 0;

        // 3. Arus Kas Berdasarkan Metode Pembayaran (Transfer Bank/QRIS vs Tunai Kasir)
        $transferRevenue = (float) Order::where('payment_method', Order::PAYMENT_METHOD_TRANSFER)->sum('total_amount');
        $transferCount = Order::where('payment_method', Order::PAYMENT_METHOD_TRANSFER)->count();

        $cashRevenue = (float) Order::where('payment_method', Order::PAYMENT_METHOD_CASH)->sum('total_amount');
        $cashCount = Order::where('payment_method', Order::PAYMENT_METHOD_CASH)->count();

        $transferPercent = $totalRevenue > 0 ? round(($transferRevenue / $totalRevenue) * 100, 1) : 0;
        $cashPercent = $totalRevenue > 0 ? round(($cashRevenue / $totalRevenue) * 100, 1) : 0;

        // 4. Tren Pendapatan Bulanan (6 Bulan Terakhir)
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $bulanSingkat = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $monthlyTrend = [];
        $maxMonthlyRevenue = 0;
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $mStart = $monthDate->copy()->startOfMonth();
            $mEnd = $monthDate->copy()->endOfMonth();

            $rev = (float) Order::whereBetween('created_at', [$mStart, $mEnd])->sum('total_amount');
            $count = Order::whereBetween('created_at', [$mStart, $mEnd])->count();

            if ($rev > $maxMonthlyRevenue) {
                $maxMonthlyRevenue = $rev;
            }

            $monthlyTrend[] = [
                'month_name'   => ($bulanIndo[$monthDate->month] ?? $monthDate->format('F')) . ' ' . $monthDate->year,
                'short_name'   => ($bulanSingkat[$monthDate->month] ?? $monthDate->format('M')) . ' ' . $monthDate->format('y'),
                'revenue'      => $rev,
                'orders_count' => $count,
            ];
        }

        // 5. Filter & Peringkat Produk Terlaris Setiap Bulan & Tahun untuk Pemilik Toko
        $productYear   = $request->input('product_year');
        $productMonth  = $request->input('product_month');
        $productPreset = $request->input('product_preset');

        $prodStartDate = null;
        $prodEndDate   = null;

        if ($productPreset === 'bulan_ini') {
            $productYear   = Carbon::now()->year;
            $productMonth  = Carbon::now()->month;
            $prodStartDate = Carbon::now()->startOfMonth()->toDateString();
            $prodEndDate   = Carbon::now()->endOfMonth()->toDateString();
        } elseif ($productPreset === 'bulan_lalu') {
            $productYear   = Carbon::now()->subMonth()->year;
            $productMonth  = Carbon::now()->subMonth()->month;
            $prodStartDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
            $prodEndDate   = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        } elseif ($productPreset === 'tahun_ini') {
            $productYear   = Carbon::now()->year;
            $productMonth  = null;
            $prodStartDate = Carbon::now()->startOfYear()->toDateString();
            $prodEndDate   = Carbon::now()->endOfYear()->toDateString();
        } elseif ($productPreset === 'semua') {
            $productYear   = null;
            $productMonth  = null;
            $prodStartDate = null;
            $prodEndDate   = null;
        } elseif ($productYear && $productMonth) {
            $prodStartDate = Carbon::createFromDate((int)$productYear, (int)$productMonth, 1)->startOfMonth()->toDateString();
            $prodEndDate   = Carbon::createFromDate((int)$productYear, (int)$productMonth, 1)->endOfMonth()->toDateString();
            $productPreset = null;
        } elseif ($productYear && empty($productMonth)) {
            $prodStartDate = Carbon::createFromDate((int)$productYear, 1, 1)->startOfYear()->toDateString();
            $prodEndDate   = Carbon::createFromDate((int)$productYear, 12, 31)->endOfYear()->toDateString();
            $productPreset = null;
        } elseif (empty($productYear) && $productMonth) {
            $currentYear   = Carbon::now()->year;
            $prodStartDate = Carbon::createFromDate($currentYear, (int)$productMonth, 1)->startOfMonth()->toDateString();
            $prodEndDate   = Carbon::createFromDate($currentYear, (int)$productMonth, 1)->endOfMonth()->toDateString();
            $productYear   = $currentYear;
            $productPreset = null;
        } else {
            // Default: Bulan Ini
            $productPreset = 'bulan_ini';
            $productYear   = Carbon::now()->year;
            $productMonth  = Carbon::now()->month;
            $prodStartDate = Carbon::now()->startOfMonth()->toDateString();
            $prodEndDate   = Carbon::now()->endOfMonth()->toDateString();
        }

        // Agregasi penjualan produk di periode terpilih
        $topProductsQuery = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id');

        if ($prodStartDate && $prodEndDate) {
            $topProductsQuery->whereBetween('orders.created_at', [
                Carbon::parse($prodStartDate)->startOfDay(),
                Carbon::parse($prodEndDate)->endOfDay(),
            ]);
        }

        $topSalesData = $topProductsQuery
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_sales'),
                DB::raw('COUNT(DISTINCT order_items.order_id) as total_orders')
            )
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        // Ambil SEMUA produk di sistem agar seluruh produk tetap tampil dengan urutan terlaris
        $allOwnerProducts = Product::with('category')->get();
        $totalPeriodProductSales = 0;
        $totalPeriodProductQty   = 0;
        $totalPeriodMaterialCost = 0;
        $totalPeriodDesignFee    = 0;
        $totalPeriodProfit       = 0;

        foreach ($allOwnerProducts as $p) {
            $stat = $topSalesData->get($p->id);
            $p->total_qty    = $stat ? (int)$stat->total_qty : 0;
            $p->total_sales  = $stat ? (float)$stat->total_sales : 0.0;
            $p->total_orders = $stat ? (int)$stat->total_orders : 0;

            // Perhitungan Bahan Pokok, Jasa Desain, dan Untung per unit produk
            $p->material_cost = (float)($p->material_cost ?? 0);
            $p->design_fee    = (float)($p->design_fee ?? 0);
            $p->unit_profit   = max(0, (float)$p->price - ($p->material_cost + $p->design_fee));
            $p->unit_profit_margin = $p->price > 0 ? round(($p->unit_profit / $p->price) * 100, 1) : 0;
            $p->unit_material_percent = $p->price > 0 ? round(($p->material_cost / $p->price) * 100, 1) : 0;
            $p->unit_design_percent   = $p->price > 0 ? round(($p->design_fee / $p->price) * 100, 1) : 0;

            // Perhitungan Bahan Pokok, Jasa Desain, dan Total Untung dari volume penjualan periode terpilih
            $p->total_material_cost = $p->total_qty * $p->material_cost;
            $p->total_design_fee    = $p->total_qty * $p->design_fee;
            $p->total_profit        = max(0, $p->total_sales - ($p->total_material_cost + $p->total_design_fee));
            $p->total_profit_margin = $p->total_sales > 0 ? round(($p->total_profit / $p->total_sales) * 100, 1) : $p->unit_profit_margin;

            $totalPeriodProductSales += $p->total_sales;
            $totalPeriodProductQty   += $p->total_qty;
            $totalPeriodMaterialCost += $p->total_material_cost;
            $totalPeriodDesignFee    += $p->total_design_fee;
            $totalPeriodProfit       += $p->total_profit;
        }

        // Rasio persentase keseluruhan periode
        $totalPeriodProfitMargin    = $totalPeriodProductSales > 0 ? round(($totalPeriodProfit / $totalPeriodProductSales) * 100, 1) : 0;
        $totalPeriodMaterialPercent = $totalPeriodProductSales > 0 ? round(($totalPeriodMaterialCost / $totalPeriodProductSales) * 100, 1) : 0;
        $totalPeriodDesignPercent   = $totalPeriodProductSales > 0 ? round(($totalPeriodDesignFee / $totalPeriodProductSales) * 100, 1) : 0;

        // Urutkan dari produk paling laris (total_qty terbanyak, lalu total_sales terbesar, lalu nama)
        $rankedProducts = $allOwnerProducts->sort(function ($a, $b) {
            if ($a->total_qty == $b->total_qty) {
                if ($a->total_sales == $b->total_sales) {
                    return strcasecmp($a->name, $b->name);
                }
                return $b->total_sales <=> $a->total_sales;
            }
            return $b->total_qty <=> $a->total_qty;
        })->values();

        // Assign nomor peringkat dan persentase kontribusi omset
        $rankNum = 1;
        foreach ($rankedProducts as $p) {
            if ($p->total_qty > 0) {
                $p->sales_rank = $rankNum++;
            } else {
                $p->sales_rank = null;
            }
            $p->sales_share = $totalPeriodProductSales > 0 ? round(($p->total_sales / $totalPeriodProductSales) * 100, 1) : 0;
            // Menjaga kompatibilitas dengan view yang memanggil $item->product->name
            $p->product = $p;
        }

        $topProducts = $rankedProducts;

        // Koleksi daftar tahun untuk filter produk
        $dbYears = Order::pluck('created_at')->map(fn($d) => $d ? Carbon::parse($d)->year : null)->filter();
        $productYears = collect([(int)Carbon::now()->year, (int)Carbon::now()->year - 1])
            ->merge($dbYears)
            ->unique()
            ->sortDesc()
            ->values();

        // 6. Transaksi Finansial Terkini (10 Pesanan Terakhir)
        $recentTransactions = Order::with(['customer', 'orderItems.product'])
            ->latest()
            ->take(10)
            ->get();

        // 7. Koleksi Pesanan untuk Modal Interaktif 4 Kartu KPI (Otomatis Tampil Saat Diklik)
        $allOrders = Order::with(['customer', 'orderItems.product'])->latest()->get();
        $todayOrders = $allOrders->filter(fn($o) => $o->created_at->isToday())->values();
        $thisMonthOrders = $allOrders->filter(fn($o) => $o->created_at->between($startOfMonth, $endOfMonth))->values();
        $unpaidOrders = $allOrders->filter(fn($o) => in_array($o->payment_status, [Order::PAYMENT_BELUM, Order::PAYMENT_MENUNGGU_KONFIRMASI], true))->values();

        return view('owner.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'lunasRevenue',
            'dpRevenue',
            'unpaidRevenue',
            'lunasOrdersCount',
            'dpOrdersCount',
            'unpaidOrdersCount',
            'todayRevenue',
            'yesterdayRevenue',
            'todayOrdersCount',
            'thisMonthRevenue',
            'lastMonthRevenue',
            'thisMonthOrdersCount',
            'thisYearRevenue',
            'thisYearOrdersCount',
            'monthGrowthPercent',
            'averageOrderValue',
            'transferRevenue',
            'transferCount',
            'cashRevenue',
            'cashCount',
            'transferPercent',
            'cashPercent',
            'monthlyTrend',
            'maxMonthlyRevenue',
            'topProducts',
            'productYear',
            'productMonth',
            'productPreset',
            'productYears',
            'totalPeriodProductSales',
            'totalPeriodProductQty',
            'totalPeriodMaterialCost',
            'totalPeriodDesignFee',
            'totalPeriodProfit',
            'totalPeriodProfitMargin',
            'totalPeriodMaterialPercent',
            'totalPeriodDesignPercent',
            'recentTransactions',
            'allOrders',
            'todayOrders',
            'thisMonthOrders',
            'unpaidOrders'
        ));
    }

    /**
     * Perbarui struktur biaya bahan pokok & jasa desain produk oleh Pemilik Toko.
     */
    public function updateProductCost(Request $request, Product $product)
    {
        $validated = $request->validate([
            'material_cost' => ['required', 'numeric', 'min:0'],
            'design_fee'    => ['required', 'numeric', 'min:0'],
        ], [
            'material_cost.required' => 'Biaya bahan pokok wajib diisi.',
            'material_cost.numeric'  => 'Biaya bahan pokok harus berupa angka.',
            'material_cost.min'      => 'Biaya bahan pokok tidak boleh kurang dari 0.',
            'design_fee.required'    => 'Biaya jasa desain wajib diisi.',
            'design_fee.numeric'     => 'Biaya jasa desain harus berupa angka.',
            'design_fee.min'         => 'Biaya jasa desain tidak boleh kurang dari 0.',
        ]);

        $product->update([
            'material_cost' => $validated['material_cost'],
            'design_fee'    => $validated['design_fee'],
        ]);

        return redirect()
            ->route('owner.dashboard')
            ->with('success', "Struktur biaya bahan pokok & jasa desain untuk produk '{$product->name}' berhasil diperbarui.");
    }
}
