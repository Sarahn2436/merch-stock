<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.submit');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::resource('products', ProductController::class);
    Route::redirect('/', '/dashboard');
    Route::view('/dashboard', 'layouts.dashboard')->name('dashboard');
    Route::view('/suppliers', 'layouts.suppliers')->name('suppliers');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

