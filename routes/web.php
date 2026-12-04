<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseController;



// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.submit');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::view('/dashboard', 'layouts.dashboard')->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/suppliers', [ProductController::class, 'attachSupplier'])->name('products.suppliers.attach');
    Route::delete('products/{product}/suppliers/{supplier}', [ProductController::class, 'detachSupplier'])->name('products.suppliers.detach');

    Route::resource('suppliers', SupplierController::class);
    Route::resource('warehouses', WarehouseController::class)->only(['index', 'show']);

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

