<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

// ==========================================
// HALAMAN LOGIN
// ==========================================

Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ==========================================
// HALAMAN YANG MEMERLUKAN LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // TRANSAKSI
    // ======================================

    // Menampilkan halaman transaksi
    Route::get(
        '/transactions',
        [TransactionController::class, 'index']
    )->name('transactions.index');

    // Menyimpan banyak barang
    Route::post(
        '/transactions',
        [TransactionController::class, 'store']
    )->name('transactions.store');

    // Menandai transaksi selesai
    Route::patch(
        '/transactions/{transaction}/complete',
        [TransactionController::class, 'complete']
    )->name('transactions.complete');

    // Mengaktifkan kembali transaksi
    Route::patch(
        '/transactions/{transaction}/restore',
        [TransactionController::class, 'restore']
    )->name('transactions.restore');

    // Menghapus catatan transaksi
    Route::delete(
        '/transactions/{transaction}',
        [TransactionController::class, 'destroy']
    )->name('transactions.destroy');

    // ======================================
    // DOWNLOAD PDF TRANSAKSI SELESAI
    // ======================================

    Route::get(
        '/transactions/{transaction}/pdf',
        [TransactionController::class, 'downloadPdf']
    )->name('transactions.pdf');

    // ======================================
    // PRODUK
    // ======================================

    // Export produk ke PDF
    Route::get(
        '/products-pdf',
        [ProductController::class, 'exportPdf']
    )->name('products.pdf');

    // CRUD Produk
    Route::resource(
        'products',
        ProductController::class
    );

});