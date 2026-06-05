<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\BerandaController;
use App\Http\Controllers\Public\BeritaController as PublicBeritaController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\PrestasiController;
use App\Http\Controllers\Admin\GuruStafController;
use App\Http\Controllers\Admin\PesanController;
use App\Http\Controllers\Admin\PengaturanController;

// Route publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profil', [BerandaController::class, 'profil'])->name('profil');
Route::get('/berita', [PublicBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PublicBeritaController::class, 'show'])->name('berita.show');
Route::get('/galeri', [BerandaController::class, 'galeri'])->name('galeri');
Route::get('/prestasi', [BerandaController::class, 'prestasi'])->name('prestasi');
Route::get('/guru-staf', [BerandaController::class, 'guruStaf'])->name('guru-staf');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->name('kontak.store');

// Route admin (harus login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('berita', BeritaController::class);
    Route::resource('galeri', GaleriController::class);
    Route::resource('prestasi', PrestasiController::class);
    Route::resource('guru-staf', GuruStafController::class);
    Route::resource('pesan', PesanController::class)->only(['index', 'show', 'destroy']);
    Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';