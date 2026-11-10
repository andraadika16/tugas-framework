<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockPredictionController;
use App\Http\Controllers\StockTransactionController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (or login if not authenticated)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Autentikasi Pengguna
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login/quick/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');

// Area Terproteksi (Login Required)
Route::middleware('auth')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Master Data Produk (CRUD)
    Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);

    // 3. Transaksi Mutasi Stok (Masuk & Keluar)
    Route::get('/transactions', [StockTransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/in', [StockTransactionController::class, 'storeIn'])->name('transactions.in');
    Route::post('/transactions/out', [StockTransactionController::class, 'storeOut'])->name('transactions.out');

    // 4. Modul Unggulan AI (Linear Regression Forecasting)
    Route::get('/predictions', [StockPredictionController::class, 'index'])->name('predictions.index');
    Route::post('/predictions/{product}/generate-history', [StockPredictionController::class, 'generateHistory'])->name('predictions.generateHistory');
    Route::get('/api/predictions/{product}', [StockPredictionController::class, 'apiData'])->name('api.predictions');
});
