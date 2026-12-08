<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\HasilAkhirController;
use App\Http\Controllers\HasilTopsisController;
use App\Http\Controllers\KonsensusController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PublikController;
use App\Http\Controllers\UnduhPdfController;
use Illuminate\Support\Facades\Route;

// Halaman publik (hanya baca) untuk anggota komunitas.
Route::get('/', [PublikController::class, 'index'])->name('publik');
Route::get('/unduh-hasil', [UnduhPdfController::class, 'publik'])->middleware('throttle:30,1')->name('publik.pdf');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/penilaian', [PenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::post('/penilaian', [PenilaianController::class, 'update'])->name('penilaian.update');

    Route::get('/hasil-saya', [HasilTopsisController::class, 'show'])->name('hasil.saya');

    Route::get('/hasil-akhir', [HasilAkhirController::class, 'show'])->name('hasil.akhir');
    Route::get('/hasil-akhir/pdf', [UnduhPdfController::class, 'decisionMaker'])->name('hasil.pdf');
    Route::post('/konsensus', [KonsensusController::class, 'jalankan'])->name('konsensus.jalankan');
    Route::post('/konsensus/reset', [KonsensusController::class, 'reset'])->name('konsensus.reset');

    Route::get('/destinasi', [DestinasiController::class, 'index'])->name('destinasi.index');
    Route::post('/destinasi', [DestinasiController::class, 'store'])->name('destinasi.store');
    Route::get('/destinasi/{alternatif}/ubah', [DestinasiController::class, 'edit'])->name('destinasi.edit');
    Route::put('/destinasi/{alternatif}', [DestinasiController::class, 'update'])->name('destinasi.update');
    Route::delete('/destinasi/{alternatif}', [DestinasiController::class, 'destroy'])->name('destinasi.destroy');

    Route::get('/akun/password', [PasswordController::class, 'edit'])->name('akun.password.edit');
    Route::post('/akun/password', [PasswordController::class, 'update'])->middleware('throttle:6,1')->name('akun.password.update');

    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/ubah', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::post('/profil', [ProfilController::class, 'update'])->middleware('throttle:20,1')->name('profil.update');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
