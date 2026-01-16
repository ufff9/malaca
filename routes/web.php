<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
// Import User/Public Controllers
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\TravelPackageController as AdminTravelPackageController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
// Import Admin Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN PUBLIK (Bisa diakses tanpa login) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [HomeController::class, 'explore'])->name('explore');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');

// Route Detail: Mengambil data paket dan galeri foto (galleries)
Route::get('/detail/{slug}', [HomeController::class, 'detail'])->name('detail');

// --- 2. HALAMAN USER LOGIN (Authenticated) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard User - Perbaikan Nama Route agar tidak error
    Route::prefix('dashboard')->group(function () {
        // Ini akan menghasilkan nama route 'dashboard'
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Tetap gunakan dashboard. untuk aksi lainnya
        Route::post('/dashboard/transaction/{id}/upload-proof', [DashboardController::class, 'uploadProof'])
            ->name('transaction.upload');
        Route::get('/ticket/{id}', [DashboardController::class, 'downloadTicket'])
            ->name('dashboard.ticket');
    });

    // Proses Checkout (Multi-step)
    Route::controller(CheckoutController::class)->group(function () {
        Route::get('/checkout/{id}', 'index')->name('checkout');

        // Perbaikan: Gunakan POST untuk kirim pilihan bank di success
        Route::post('/checkout/process/{id}', 'process')->name('checkout_process');
        Route::post('/checkout/create/{id}', 'create')->name('checkout-create');
        Route::delete('/checkout/remove/{id}', 'remove')->name('checkout-remove');

        Route::post('/checkout/confirm/{id}', 'success')->name('checkout_success');
    });

    // Review & Rating (Setelah user kembali dari perjalanan)
    Route::post('/detail/{id}/review', [ReviewController::class, 'store'])->name('review.store');

    // Pengaturan Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- 3. HALAMAN ADMIN (Role: Admin) ---
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // Dashboard Admin (Statistik Penjualan & Total Paket)
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // CRUD Paket Wisata (Title, Location, Duration, dll)
        Route::resource('travel-package', AdminTravelPackageController::class);

        // CRUD Gallery (Foto-foto untuk paket wisata)
        Route::resource('gallery', AdminGalleryController::class);

        // Manajemen Transaksi (Update Status: PENDING, SUCCESS, CANCEL)
        Route::get('transaction/{id}/set-status/{status}', [AdminTransactionController::class, 'setStatus'])
            ->name('transaction-set-status');
        Route::resource('transaction', AdminTransactionController::class);
    });

// Load authentication routes (Login, Register, Forgot Password)
require __DIR__.'/auth.php';
