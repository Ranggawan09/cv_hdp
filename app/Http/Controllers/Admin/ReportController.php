<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Tampilkan rekapitulasi transaksi otomatis dan laporan per periode (Sequence Diagram Lihat Laporan Transaksi).
     */
    public function index(Request $request)
    {
        $request->validate([
            'start_date'     => ['nullable', 'date'],
            'end_date'       => ['nullable', 'date'],
            'day'            => ['nullable', 'date'],
            'year'           => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'month'          => ['nullable', 'integer', 'min:1', 'max:12'],
            'preset'         => ['nullable', 'string', 'in:hari_ini,kemarin,7_hari,bulan_ini,bulan_lalu,tahun_ini,semua'],
            'payment_status' => ['nullable', 'string', 'in:semua,lunas,dp,belum,menunggu_konfirmasi'],
            'status'         => ['nullable', 'string', 'in:semua,menunggu_desain,proses_sablon,finishing,siap_diambil,dikirim,selesai'],
            'payment_method' => ['nullable', 'string', 'in:semua,transfer,cash'],
            'q'              => ['nullable', 'string', 'max:100'],
        ]);

        $preset        = $request->input('preset');
        $startDate     = $request->input('start_date');
        $endDate       = $request->input('end_date');
        $day           = $request->input('day');
        $year          = $request->input('year');
        $month         = $request->input('month');
        $paymentStatus = $request->input('payment_status');
        $status        = $request->input('status');
        $paymentMethod = $request->input('payment_method');
        $search        = $request->input('q');

        // Logic filter tanggal berdasarkan Tahun, Bulan, Hari, Range, atau Preset
        if ($day) {
            $startDate = Carbon::parse($day)->toDateString();
            $endDate   = Carbon::parse($day)->toDateString();
            $preset    = null;
        } elseif ($year && $month) {
            $startDate = Carbon::createFromDate((int)$year, (int)$month, 1)->startOfMonth()->toDateString();
            $endDate   = Carbon::createFromDate((int)$year, (int)$month, 1)->endOfMonth()->toDateString();
            $preset    = null;
        } elseif ($year && empty($month)) {
            $startDate = Carbon::createFromDate((int)$year, 1, 1)->startOfYear()->toDateString();
            $endDate   = Carbon::createFromDate((int)$year, 12, 31)->endOfYear()->toDateString();
            $preset    = null;
        } elseif (empty($year) && $month) {
            $currentYear = Carbon::now()->year;
            $startDate   = Carbon::createFromDate($currentYear, (int)$month, 1)->startOfMonth()->toDateString();
            $endDate     = Carbon::createFromDate($currentYear, (int)$month, 1)->endOfMonth()->toDateString();
            $year        = $currentYear;
            $preset      = null;
        } elseif ($preset === 'hari_ini') {
            $startDate = Carbon::today()->toDateString();
            $endDate   = Carbon::today()->toDateString();
        } elseif ($preset === 'kemarin') {
            $startDate = Carbon::yesterday()->toDateString();
            $endDate   = Carbon::yesterday()->toDateString();
        } elseif ($preset === '7_hari') {
            $startDate = Carbon::today()->subDays(6)->toDateString();
            $endDate   = Carbon::today()->toDateString();
        } elseif ($preset === 'bulan_ini') {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->endOfMonth()->toDateString();
            $year      = Carbon::now()->year;
            $month     = Carbon::now()->month;
        } elseif ($preset === 'bulan_lalu') {
            $startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->subMonth()->endOfMonth()->toDateString();
            $year      = Carbon::now()->subMonth()->year;
            $month     = Carbon::now()->subMonth()->month;
        } elseif ($preset === 'tahun_ini') {
            $startDate = Carbon::now()->startOfYear()->toDateString();
            $endDate   = Carbon::now()->endOfYear()->toDateString();
            $year      = Carbon::now()->year;
        }

        // Koleksi daftar tahun yang tersedia dari data pesanan
        $dbYears = Order::pluck('created_at')->map(fn($d) => $d ? Carbon::parse($d)->year : null)->filter();
        $availableYears = collect([(int)Carbon::now()->year, (int)Carbon::now()->year - 1])
            ->merge($dbYears)
            ->unique()
            ->sortDesc()
            ->values();

        // Base query transaksi
        $query = Order::with(['customer', 'orderItems.product', 'statusHistories']);

        // Filter rentang tanggal
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        } elseif ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        } elseif ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        // Filter status pembayaran
        if ($paymentStatus && $paymentStatus !== 'semua') {
            $query->where('payment_status', $paymentStatus);
        }

        // Filter status pengerjaan produksi
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        // Filter metode pembayaran
        if ($paymentMethod && $paymentMethod !== 'semua') {
            $query->where('payment_method', $paymentMethod);
        }

        // Filter pencarian teks (No Pesanan, Nama, atau Nomor WhatsApp)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('whatsapp', 'like', "%{$search}%");
                  });
            });
        }

        // Menghitung ringkasan & keuangan otomatis
        $totalOrders    = (clone $query)->count();
        $totalRevenue   = (float) (clone $query)->sum('total_amount');

        // Kas masuk riil = Full Lunas + DP 50% yang sudah diterima
        $fullLunasSum   = (float) (clone $query)->where('payment_status', Order::PAYMENT_LUNAS)->sum('total_amount');
        $dpReceivedSum  = (float) (clone $query)->where('payment_status', Order::PAYMENT_DP)->sum('dp_amount');
        $actualCashIn   = $fullLunasSum + $dpReceivedSum;

        // Piutang / Belum Lunas
        $dpRemainingSum = (float) (clone $query)->where('payment_status', Order::PAYMENT_DP)->sum('remaining_amount');
        $unpaidSum      = (float) (clone $query)->whereIn('payment_status', [Order::PAYMENT_BELUM, Order::PAYMENT_MENUNGGU_KONFIRMASI])->sum('total_amount');
        $totalReceivable= $dpRemainingSum + $unpaidSum;

        // Volume pengerjaan
        $pendingCount   = (clone $query)->whereNotIn('status', ['siap_diambil', 'dikirim', 'selesai'])->count();
        $completedCount = (clone $query)->whereIn('status', ['siap_diambil', 'dikirim', 'selesai'])->count();

        // Arus kas per metode
        $transferRevenue = (float) (clone $query)->where('payment_method', Order::PAYMENT_METHOD_TRANSFER)->sum('total_amount');
        $cashRevenue     = (float) (clone $query)->where('payment_method', Order::PAYMENT_METHOD_CASH)->sum('total_amount');

        // Kompatibilitas variabel lama
        $lunasRevenue   = $actualCashIn;

        // Cek jika mode cetak laporan formal untuk Pemilik
        if ($request->boolean('print')) {
            $orders = $query->latest('created_at')->get();
            return view('admin.reports.print', compact(
                'orders',
                'startDate',
                'endDate',
                'preset',
                'day',
                'year',
                'month',
                'availableYears',
                'totalRevenue',
                'lunasRevenue',
                'actualCashIn',
                'fullLunasSum',
                'dpReceivedSum',
                'totalReceivable',
                'totalOrders',
                'pendingCount',
                'completedCount',
                'transferRevenue',
                'cashRevenue',
                'paymentStatus',
                'status',
                'paymentMethod',
                'search'
            ));
        }

        $orders = $query->latest('created_at')->paginate(20)->withQueryString();

        return view('admin.reports.index', compact(
            'orders',
            'startDate',
            'endDate',
            'preset',
            'day',
            'year',
            'month',
            'availableYears',
            'totalRevenue',
            'lunasRevenue',
            'actualCashIn',
            'fullLunasSum',
            'dpReceivedSum',
            'totalReceivable',
            'totalOrders',
            'pendingCount',
            'completedCount',
            'transferRevenue',
            'cashRevenue',
            'paymentStatus',
            'status',
            'paymentMethod',
            'search'
        ));
    }
}
