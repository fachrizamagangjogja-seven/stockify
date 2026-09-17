<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Web Routes - Stockify
|--------------------------------------------------------------------------
*/



// --- Rute Tamu (Hanya jika belum login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
});

// --- Rute Terproteksi (Wajib Login) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // 1. UMUM (Bisa diakses Admin, Manager, dan Staff)
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // 2. OPERASIONAL MUTASI STOK (Staff, Manager, dan Admin)
    Route::middleware('role:staff,manager')->group(function () {
        Route::resource('stock-in', StockInController::class)->only(['index', 'store', 'destroy']);
        Route::resource('stock-out', StockOutController::class)->only(['index', 'store', 'destroy']);
    });

    // 3. LAPORAN & LIHAT DATA MASTER (Manager dan Admin)
    Route::middleware('role:manager')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
        Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');

        // Hak akses melihat daftar Supplier (Read-Only)
        Route::resource('suppliers', SupplierController::class)->only(['index', 'show']);

        // Unduh Katalog Produk & Template Import (Diletakkan sebelum resource agar tidak terbaca sebagai ID produk)
        Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
        Route::get('/products/template-import', [ProductController::class, 'templateImport'])->name('products.template-import');

        // Hak akses melihat daftar Produk (Read-Only)
        Route::resource('products', ProductController::class)->only(['index', 'show']);
    });

    // 4. MODIFIKASI MASTER DATA & AUDIT TRAIL (Eksklusif Admin)
    Route::middleware('role:admin')->group(function () {
        // Master Kategori
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Operasi Tambah, Edit, dan Hapus (Supplier)
        Route::resource('suppliers', SupplierController::class)->except(['index', 'show']);

        // Import Data Produk Massal (Eksklusif Admin)
        Route::post('/products/import', [ProductController::class, 'import'])->name('products.import');

        // Operasi Tambah, Edit, dan Hapus (Produk)
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::resource('products', ProductController::class)->except(['index', 'show', 'destroy']);

        // Audit Trail Log Aktivitas
        Route::get('/reports/activities', [ReportController::class, 'activityLog'])->name('reports.activities');

        // Modul Manajemen Pengguna
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);

        Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});
    });

    // 5. MODUL STOCK OPNAME
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock-opname.index');
    Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock-opname.store');
});