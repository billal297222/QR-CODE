<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrPdfController;
use App\Http\Controllers\LocationController;

Route::get('/', [QrPdfController::class, 'showQr'])->name('qr.show');
Route::get('/qr-download', [QrPdfController::class, 'downloadQrPdf'])->name('qr.download');




Route::get('/map', [LocationController::class, 'index'])->name('locations.map');
Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
