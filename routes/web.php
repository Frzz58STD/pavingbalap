<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Public Routes (Frontend)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
// Redirect URL /dashboard lama ke /admin/dashboard
Route::redirect('/dashboard', '/admin/dashboard');

// Route Frontend Artikel Public
Route::get('/artikel', [ArticleController::class, 'frontendIndex'])->name('frontend.articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('frontend.articles.show');

/*
|--------------------------------------------------------------------------
| Admin & Superadmin Panel Routes
|--------------------------------------------------------------------------
*/

//eksell
Route::get('/rekap/export-excel', [RekapController::class, 'exportExcel'])->name('rekap.exportExcel');
// Inpoiss
Route::middleware(['auth', 'permission:view-pesanan'])->prefix('admin')->name('admin.')->group(function () {
    // Route cetak/download Invoice & Surat Jalan
  Route::get('/pesanan/{id}/invoice/preview', [PesananController::class, 'previewInvoice'])->name('pesanan.invoice.preview');
    
    // Route khusus cetak (langsung trigger window.print / stream PDF)
    Route::get('/pesanan/{id}/invoice/print', [PesananController::class, 'printInvoice'])->name('pesanan.invoice.print');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.access'])
    ->group(function () {

        // 1. Dashboard Utama Admin & Superadmin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 2. Modul Operasional Admin & Superadmin
        Route::resource('pelanggan', PelangganController::class);
        Route::resource('produk', ProdukController::class);
        Route::resource('pesanan', PesananController::class);
        Route::resource('bahan_baku', BahanBakuController::class);
        Route::resource('articles', ArticleController::class);
        Route::resource('rekap', RekapController::class);

        // 3. Modul Khusus Superadmin (Manajemen User/Admin)
        Route::middleware('superadmin')->group(function () {
            Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
            Route::get('/admins/{user}/edit', [AdminController::class, 'edit'])->name('admins.edit');
            Route::put('/admins/{user}', [AdminController::class, 'update'])->name('admins.update');
        });
    });

/*
|--------------------------------------------------------------------------
| User Profile & Breeze Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';