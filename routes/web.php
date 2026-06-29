<?php

use App\Http\Controllers\PrankQrController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PrankQrController::class, 'index'])->name('prank.index');
// Rute untuk memproses form (POST)
Route::post('/generate-prank', [PrankQrController::class, 'generate'])->name('prank.generate');

// JALUR AMAN: Jika di-refresh (GET), otomatis dikembalikan ke halaman depan tanpa error!
Route::get('/generate-prank', function () {
    return redirect()->route('prank.index');
});

// Route yang akan dibuka saat target men-scan QR Code
Route::get('/jebakan', [PrankQrController::class, 'showPrank'])->name('prank.show');
