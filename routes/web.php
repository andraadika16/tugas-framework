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
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login/quick/{role}', [AuthController::class, 'quickLogin'])->name('login.quick');

// Area Terproteksi (Login Required)
Route::middleware('auth')->group(function () {
    // 1. Dashboard (Semua peran: admin, staff, owner)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Master Data Produk
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/export', [ProductController::class, 'exportCsv'])->name('products.export');
    Route::middleware('role:admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // 3. Transaksi Mutasi Stok (Admin & Staf/Kasir) & Kartu Stok (Semua peran)
    Route::get('/ledger', [StockTransactionController::class, 'ledger'])->name('transactions.ledger');
    Route::get('/transactions/export', [StockTransactionController::class, 'exportLedgerCsv'])->name('transactions.export');
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/transactions', [StockTransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/in', [StockTransactionController::class, 'storeIn'])->name('transactions.in');
        Route::post('/transactions/out', [StockTransactionController::class, 'storeOut'])->name('transactions.out');
    });

    // 4. Modul Unggulan AI (Admin & Owner)
    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/predictions', [StockPredictionController::class, 'index'])->name('predictions.index');
        Route::get('/predictions/export', [StockPredictionController::class, 'exportCsv'])->name('predictions.export');
        Route::get('/api/predictions/{product}', [StockPredictionController::class, 'apiData'])->name('api.predictions');
    });

    Route::post('/predictions/{product}/generate-history', [StockPredictionController::class, 'generateHistory'])
        ->middleware('role:admin')
        ->name('predictions.generateHistory');
});
