<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\TableController as AdminTableController;

// Public Front-end Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tables/status', [PaymentController::class, 'tableStatus'])->name('tables.status');
Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran');
Route::post('/pembayaran/checkout', [PaymentController::class, 'checkout'])
    ->middleware('throttle:10,1') // Maks. 10 pesanan per menit per IP untuk mencegah spam
    ->name('pembayaran.checkout');
Route::post('/pembayaran/batal', [PaymentController::class, 'cancelOrder'])->name('pembayaran.cancel');
Route::get('/konfirmasi-pembayaran', [PaymentController::class, 'confirmation'])->name('pembayaran.confirmation');
Route::get('/pembayaran/status', [PaymentController::class, 'checkStatus'])->name('pembayaran.status');

// Admin Guest Routes (Login)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

// Admin Protected Routes (Wajib Login)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [AdminDashboardController::class, 'chartData'])->name('dashboard.chart');

    // Kelola Menu
    Route::get('/menu', [AdminMenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/terlaris', [AdminMenuController::class, 'terlaris'])->name('menu.terlaris');
    Route::get('/menu/tambah', [AdminMenuController::class, 'create'])->name('menu.create');
    Route::post('/menu', [AdminMenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit', [AdminMenuController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}', [AdminMenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminMenuController::class, 'destroy'])->name('menu.destroy');

    // Pesanan (Dine In & Take Away)
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/dine-in', [AdminPesananController::class, 'dineIn'])->name('pesanan.dine_in');
    Route::get('/pesanan/take-away', [AdminPesananController::class, 'takeAway'])->name('pesanan.take_away');
    Route::get('/pesanan/baru', [AdminPesananController::class, 'create'])->name('pesanan.create');
    Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::patch('/pesanan/{id}/mark-paid', [AdminPesananController::class, 'markAsPaid'])->name('pesanan.markPaid');
    Route::delete('/pesanan/{id}', [AdminPesananController::class, 'destroy'])->name('pesanan.destroy');

    // Kelola Meja
    Route::get('/tables', [AdminTableController::class, 'index'])->name('tables.index');
    Route::get('/tables/status', [AdminTableController::class, 'status'])->name('tables.status');
    Route::post('/tables', [AdminTableController::class, 'store'])->name('tables.store');
    Route::patch('/tables/{tableNumber}/toggle', [AdminTableController::class, 'toggle'])
        ->whereNumber('tableNumber')
        ->name('tables.toggle');
    Route::delete('/tables/{tableNumber}', [AdminTableController::class, 'destroy'])
        ->whereNumber('tableNumber')
        ->name('tables.destroy');
    Route::post('/tables/reset', [AdminTableController::class, 'reset'])->name('tables.reset');

    // Kelola Banner & Gambar Landing Page
    Route::get('/banner', [AdminBannerController::class, 'index'])->name('banner.index');
    Route::post('/banner/update', [AdminBannerController::class, 'update'])->name('banner.update');
    Route::post('/banner/reset', [AdminBannerController::class, 'reset'])->name('banner.reset');

    // Pengaturan Akun
    Route::get('/akun', [AdminAkunController::class, 'index'])->name('akun');
    Route::put('/akun', [AdminAkunController::class, 'update'])->name('akun.update');
});
