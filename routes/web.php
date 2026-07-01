<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScreeningController;
use Illuminate\Support\Facades\Route;

// Halaman Depan (Landing Page) - Bisa diakses tanpa login
Route::get('/', function () {
    return view('welcome');
});

// Dashboard setelah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// =========================================================================
// [FITUR SECURITY]: Screening dilindungi middleware 'auth'
// User WAJIB login terlebih dahulu sebelum bisa melakukan screening
// =========================================================================
Route::middleware('auth')->group(function () {
    // Profile (bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Halaman Step 1: Input Data Diri
    Route::get('/screening', [ScreeningController::class, 'index'])->name('screening.index');
    Route::post('/screening/simpan-data', [ScreeningController::class, 'storeDataDiri'])->name('screening.storeData');

    // Halaman Step 2: Kuesioner Gejala
    Route::get('/screening/gejala', [ScreeningController::class, 'viewGejala'])->name('screening.gejala');
    Route::post('/screening/proses', [ScreeningController::class, 'processDiagnosa'])->name('screening.process');

    // Halaman Step 3: Hasil Diagnosa (dilindungi Policy)
    Route::get('/screening/hasil/{id}', [ScreeningController::class, 'showResult'])->name('screening.result');

    // Riwayat Screening
    Route::get('/riwayat', [ScreeningController::class, 'riwayat'])->name('screening.riwayat');
});

require __DIR__.'/auth.php';
