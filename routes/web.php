<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman Landing Page Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Area Terproteksi (Login Diperlukan)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Profil
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Komunitas Kreatif (Dapat diakses seluruh role pengguna)
    Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
    Route::post('/community/posts', [CommunityController::class, 'storePost'])->name('community.storePost');
    Route::post('/community/posts/{id}/like', [CommunityController::class, 'likePost'])->name('community.likePost');

    // Manajemen Transaksi & Riwayat (Admin, Kasir, Pemilik UMKM)
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{id}/receipt', [TransactionController::class, 'printReceipt'])->name('transactions.receipt');

    // Sistem Kasir Digital POS (Admin & Kasir)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/cashier', [CashierController::class, 'index'])->name('cashier.index');
        Route::post('/cashier/checkout', [CashierController::class, 'checkout'])->name('cashier.checkout');
        Route::get('/cashier/receipt/{id}', [CashierController::class, 'receipt'])->name('cashier.receipt');
    });

    // Manajemen Produk (Admin & Pemilik UMKM)
    Route::middleware('role:admin,pemilik_umkm')->group(function () {
        Route::resource('products', ProductController::class);
        
        // Manajemen Stok & Peringatan Stok
        Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');
        Route::get('/stocks/history', [StockController::class, 'history'])->name('stocks.history');
        Route::post('/stocks/adjust', [StockController::class, 'adjust'])->name('stocks.adjust');

        // Laporan Penjualan
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    });

    // Manajemen Kategori Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
    });
});
