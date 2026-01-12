<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. GUEST (Login Area)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
});

// 2. AUTHENTICATED USERS
Route::middleware('auth')->group(function () {
    
    // Global Auth Routes
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', function() { return redirect()->route('dashboard'); });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- GROUP: VIEW ONLY (Staff, Owner, Admin) ---
    // User dengan permission 'view products' bisa lihat list produk (untuk cek stok/harga)
    Route::middleware(['permission:view products'])->group(function() {
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    });

    // --- GROUP: OPERATIONAL (Kasir / POS) ---
    // Diakses oleh: Staff, Owner, Super Admin
    Route::middleware(['role:staff|owner|super-admin'])->group(function() {
        // POS System
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::get('/pos/search', [PosController::class, 'search'])->name('pos.search');
        Route::post('/pos/store', [PosController::class, 'store'])->name('pos.store');
        
        // Transaksi (Staff bisa lihat history & print struk)
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{transaction}/print', [TransactionController::class, 'print'])->name('transactions.print');
        
        // Stok Opname (Adjustment)
        Route::post('/inventory/adjust', [StockAdjustmentController::class, 'store'])->name('inventory.adjust');
    });

    // --- GROUP: MANAGERIAL / BACKOFFICE ---
    // Diakses oleh: Owner, Super Admin Only
    Route::middleware(['role:owner|super-admin'])->group(function () {
        
        // CATEGORIES (Full CRUD + Import)
        Route::prefix('categories')->name('categories.')->controller(CategoryController::class)->group(function () {
            Route::get('/', 'index')->name('index'); 
            Route::post('/', 'store')->name('store');
            Route::get('/template/download', 'template')->name('template'); // Added back
            Route::post('/import', 'import')->name('import');               // Added back
            Route::get('/{category}', 'show')->name('show');
            Route::put('/{category}', 'update')->name('update');
            Route::delete('/{category}', 'destroy')->name('destroy');
        });

        // PRODUCTS (Write Access Only)
        Route::prefix('products')->name('products.')->controller(ProductController::class)->group(function () {
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{product}/edit', 'edit')->name('edit');
            Route::put('/{product}', 'update')->name('update');
            Route::delete('/{product}', 'destroy')->name('destroy');
        });

        // SETTINGS
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // USER MANAGEMENT (Explicit Routes)
        Route::prefix('users')->name('users.')->controller(UserController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{user}', 'update')->name('update');
            Route::delete('/{user}', 'destroy')->name('destroy');
        });
    });

    Route::middleware(['role:owner|super-admin'])->prefix('reports')->name('reports.')->group(function () {
        // 1. Halaman Menu Utama (Hub)
        Route::get('/', [ReportController::class, 'index'])->name('index');

        // 2. Laporan Penjualan (Omzet & Detail Transaksi per periode)
        Route::get('/sales', [ReportController::class, 'sales'])->name('sales');

        // 3. Laporan Produk (Best Seller / Terlaris)
        Route::get('/top-products', [ReportController::class, 'topProducts'])->name('top-products');
        
        // 4. Export Excel (Nanti)
        Route::get('/sales/export', [ReportController::class, 'exportSales'])->name('sales.export');

        Route::get('/stock-analysis', [ReportController::class, 'stockAnalysis'])->name('stock-analysis');
    });
});