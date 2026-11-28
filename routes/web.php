<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductCostController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Customer\CatalogController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\TrackingController;
use App\Http\Controllers\Customer\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Transaksi & Pelacakan CV Hari Dua Putra
| Sesuai Sequence Diagram: Login, Katalog & Cari, Upload Desain & Keranjang,
| Checkout Pesanan & WA API, serta Lacak Pesanan
|--------------------------------------------------------------------------
*/

// 1. Beranda
Route::get('/', function () {
    $products = \App\Models\Product::with('category')->latest()->take(8)->get();
    $featuredProducts = \App\Models\Product::with('category')->inRandomOrder()->take(4)->get();
    $totalProducts = \App\Models\Product::count();
    $categories = \App\Models\Category::withCount('products')->get();
    return view('welcome', compact('products', 'featuredProducts', 'totalProducts', 'categories'));
})->name('home');

// 2. Katalog & Cari Produk (Diagram 2)
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/katalog/{product}', [CatalogController::class, 'show'])->name('catalog.show');

// 3. Upload Desain & Keranjang Belanja (Diagram 3)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

// 4. Checkout Pesanan & WhatsApp API (Diagram 4)
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/sukses/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// 5. Lacak Pesanan (Diagram 5)
Route::get('/lacak', [TrackingController::class, 'index'])->name('tracking');
Route::get('/lacak-pesanan', [TrackingController::class, 'index'])->name('tracking.index');
Route::post('/lacak', function (Request $request) {
    $request->validate([
        'order_number' => 'required|string',
    ], [
        'order_number.required' => 'Nomor pesanan wajib diisi.',
    ]);

    $orderNumber = trim($request->input('order_number'));
    return redirect()->route('tracking.show', $orderNumber);
})->name('tracking.search');
Route::get('/lacak/{orderNumber}', [TrackingController::class, 'show'])->name('tracking.show');
Route::post('/lacak/{orderNumber}/upload-bukti', [TrackingController::class, 'uploadProof'])->name('tracking.upload-proof');

// 6. Kontak & Lokasi
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');

// 7. Autentikasi Pengguna & Logout (Diagram 1)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// 7b. Profil Pelanggan & Riwayat Pesanan
Route::get('/profil', function () {
    return view('customer.profile');
})->name('customer.profile');
Route::get('/riwayat-pesanan', [TrackingController::class, 'index'])->name('customer.orders');

// 8. Panel Internal (Dilindungi Auth & Role Admin / Owner)
Route::middleware(['auth', 'role:admin,owner'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/costs', [ProductCostController::class, 'index'])->name('costs.index');
    Route::put('/costs/{product}', [ProductCostController::class, 'update'])->name('costs.update');
    Route::resource('customers', CustomerController::class);
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('orders.confirm-payment');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// 8b. Panel Pemilik Toko (Eksekutif - Khusus Pemilik Toko / Owner)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('owner.dashboard');
    });
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::post('/products/{product}/cost', [OwnerDashboardController::class, 'updateProductCost'])->name('products.updateCost');
});

// 9. Fonnte WhatsApp Chatbot Webhook (Incoming Messages)
Route::post('/fonnte/webhook', [\App\Http\Controllers\FonnteWebhookController::class, 'handle'])->name('fonnte.webhook');
