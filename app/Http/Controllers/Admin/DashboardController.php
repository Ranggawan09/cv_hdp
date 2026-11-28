<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin.
     */
    public function index()
    {
        $totalOrders    = Order::count();
        $pendingOrders  = Order::where('status', Order::STATUS_MENUNGGU_DESAIN)->count();
        $totalProducts  = Product::count();
        $totalCustomers = Customer::count();

        // 4 Fase Status Produksi Sablon & Percetakan
        $menungguDesainCount = Order::where('status', Order::STATUS_MENUNGGU_DESAIN)->count();
        $prosesSablonCount   = Order::where('status', Order::STATUS_PROSES_SABLON)->count();
        $finishingCount      = Order::where('status', Order::STATUS_FINISHING)->count();
        $siapDiambilCount    = Order::where('status', Order::STATUS_SIAP_DIAMBIL)->count();

        $recentOrders = Order::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // 5 Produk Terlaris Bulan Berjalan
        $monthSales = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ])
            ->select(
                'order_items.product_id',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('order_items.product_id')
            ->get()
            ->keyBy('product_id');

        $topProducts = Product::with('category')->get()->map(function ($p) use ($monthSales) {
            $stat = $monthSales->get($p->id);
            $p->sold_qty     = $stat ? (int)$stat->total_qty : 0;
            $p->sold_revenue = $stat ? (float)$stat->total_revenue : 0.0;
            return $p;
        })->sortByDesc('sold_qty')->values()->take(5);

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'totalProducts',
            'totalCustomers',
            'menungguDesainCount',
            'prosesSablonCount',
            'finishingCount',
            'siapDiambilCount',
            'recentOrders',
            'topProducts'
        ));
    }
}
