<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\StockAdjustmentController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', function () {
        return view('dashboard.index'); 
    })->name('dashboard');
    
    Route::get('/', function() {
        return redirect()->route('dashboard');
    });

    Route::controller(CategoryController::class)->prefix('categories')->name('categories.')->group(function () {
        Route::get('/', 'index')->name('index'); 
        
        Route::post('/', 'store')->name('store'); 
        
        Route::get('/{category}', 'show')->name('show');
        
        Route::put('/{category}', 'update')->name('update');
        
        Route::delete('/{category}', 'destroy')->name('destroy');

        Route::get('/template/download', 'template')->name('template');
        Route::post('/import', 'import')->name('import');
    });

    Route::controller(ProductController::class)
    ->prefix('products') // URL: /products/...
    ->name('products.')  // Route Name: products.index, products.store
    ->group(function () {
        
        // 1. List & Create
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        
        // 2. Edit & Update (Binding Model UUID otomatis jalan)
        Route::get('/{product}/edit', 'edit')->name('edit');
        Route::put('/{product}', 'update')->name('update');
        
        // 3. Delete
        Route::delete('/{product}', 'destroy')->name('destroy');

        // Note: Nanti kita tambah route khusus API Kasir di sini
        // Route::get('/scan/{barcode}', 'scanByBarcode')->name('scan');
    });

    Route::post('/inventory/adjust', [StockAdjustmentController::class, 'store'])
        ->name('inventory.adjust');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/search', [PosController::class, 'search'])->name('pos.search');
    Route::post('/pos/store', [PosController::class, 'store'])->name('pos.store');
});