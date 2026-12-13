<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:laboran'])->group(function () {
    Route::resource('barang', BarangController::class);
});

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
    Route::post('/peminjaman', [SiswaPeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/riwayat-pinjam', [SiswaPeminjamanController::class, 'index'])->name('riwayat.index');
});

require __DIR__ . '/auth.php';