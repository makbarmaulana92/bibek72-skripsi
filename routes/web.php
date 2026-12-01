<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RestaurantTableController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\OrderStatusController as CustomerOrderStatusController;
use App\Http\Controllers\Customer\QrisPaymentController as CustomerQrisPaymentController;
use App\Http\Controllers\Dapur\DashboardController as DapurDashboardController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\PaymentController as KasirPaymentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Pengguna yang sudah login diarahkan ke dashboardnya. Tanpa ini, "/" melempar
    // ke /login dan middleware guest melempar balik ke "/" sehingga terjadi loop.
    if (Auth::check()) {
        return redirect()->to(Auth::user()->dashboardUrl());
    }

    return redirect()->route('login');
})->name('home');

// Alur Pemesanan Pelanggan via QR Code (Tanpa Registrasi)
Route::prefix('order')->name('customer.order.')->group(function (): void {
    Route::get('/meja/{qr_token}', [CustomerOrderController::class, 'menu'])->name('menu');
    Route::post('/meja/{qr_token}/checkout', [CustomerOrderController::class, 'checkout'])->name('checkout');
    Route::get('/status/{order_code}', [CustomerOrderStatusController::class, 'show'])->name('status');
    Route::get('/status/{order_code}/check', [CustomerOrderStatusController::class, 'check'])->name('status.check');
    // Klaim Pembayaran QRIS Statis oleh Pelanggan
    Route::post('/status/{order_code}/bayar-qris', [CustomerQrisPaymentController::class, 'claim'])->name('qris.claim');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Master Data Kategori Menu
        Route::resource('categories', CategoryController::class);

        // Master Data Menu Makanan & Minuman
        Route::resource('menus', MenuController::class);
        Route::patch('menus/{menu}/toggle', [MenuController::class, 'toggleAvailability'])->name('menus.toggle');

        // Master Data Meja & QR Code
        Route::resource('tables', RestaurantTableController::class);
        Route::get('tables/{table}/qrcode', [RestaurantTableController::class, 'qrcode'])->name('tables.qrcode');
        Route::get('tables/{table}/qrcode/download', [RestaurantTableController::class, 'downloadQrcode'])->name('tables.qrcode.download');

        // Manajemen Staf Pengguna
        Route::resource('users', AdminUserController::class);

        // Pengaturan Pembayaran QRIS
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::delete('settings/qris', [SettingController::class, 'destroyQris'])->name('settings.qris.destroy');

        // Laporan Transaksi & Ekspor
        Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [AdminReportController::class, 'export'])->name('reports.export');
    });

Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'role:kasir'])
    ->group(function (): void {
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

        // Manajemen Pembayaran & Struk
        Route::get('/orders/{order}/pay', [KasirPaymentController::class, 'show'])->name('orders.pay');
        Route::post('/orders/{order}/pay', [KasirPaymentController::class, 'process'])->name('orders.pay.process');
        Route::get('/orders/{order}/receipt', [KasirPaymentController::class, 'receipt'])->name('orders.receipt');
        // Pembatalan Pesanan yang Belum Dibayar
        Route::post('/orders/{order}/cancel', [KasirPaymentController::class, 'cancel'])->name('orders.cancel');
        // Verifikasi Manual Klaim Pembayaran QRIS
        Route::post('/orders/{order}/verify', [KasirPaymentController::class, 'verify'])->name('orders.verify');
        Route::post('/orders/{order}/reject', [KasirPaymentController::class, 'reject'])->name('orders.reject');

        // Rekap Transaksi Harian
        Route::get('/rekap', [KasirPaymentController::class, 'rekap'])->name('rekap');
    });

Route::prefix('dapur')
    ->name('dapur.')
    ->middleware(['auth', 'role:dapur'])
    ->group(function (): void {
        Route::get('/dashboard', [DapurDashboardController::class, 'index'])->name('dashboard');

        // Penguncian Pesanan (Lock Order) & Status Pengerjaan Dapur
        Route::post('/orders/{order}/claim', [DapurDashboardController::class, 'claim'])->name('orders.claim');
        Route::post('/orders/{order}/release', [DapurDashboardController::class, 'release'])->name('orders.release');
        Route::post('/orders/{order}/start-cooking', [DapurDashboardController::class, 'startCooking'])->name('orders.start-cooking');
        Route::post('/orders/{order}/finish-cooking', [DapurDashboardController::class, 'finishCooking'])->name('orders.finish-cooking');
        Route::post('/orders/{order}/complete', [DapurDashboardController::class, 'complete'])->name('orders.complete');
    });
