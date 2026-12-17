<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\DashboardController;


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.submit');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/suppliers', [ProductController::class, 'attachSupplier'])->name('products.suppliers.attach');
    Route::delete('products/{product}/suppliers/{supplier}', [ProductController::class, 'detachSupplier'])->name('products.suppliers.detach');
    Route::resource('suppliers', SupplierController::class);
    Route::resource('warehouse', WarehouseController::class);
    Route::post('products/{product}/movements', [StockMovementController::class, 'store'])
        ->name('products.movements.store');
    Route::post('products/{product}/transfers', [StockMovementController::class, 'transfer'])
        ->name('products.transfers.store');
    route::get('/reports/reorder', [DashboardController::class, 'reorderReport'])->name('reports.reorder');
    Route::get('products/{product}/movements/export', [StockMovementController::class, 'exportCsv'])
    ->name('products.movements.export');


    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

