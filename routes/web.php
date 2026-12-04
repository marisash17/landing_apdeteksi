<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Dibatasi 10 permintaan/menit per IP agar tidak disalahgunakan.
Route::get('/unduh', [LandingController::class, 'download'])
    ->middleware('throttle:10,1')
    ->name('download');
