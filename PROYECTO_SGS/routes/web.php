<?php

use App\Http\Controllers\PublicRequestController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// ---------- Zona pública ----------
Route::get('/', [PublicRequestController::class, 'create'])->name('requests.create');

Route::post('/solicitudes', [PublicRequestController::class, 'store'])
    ->middleware('throttle:request-create')
    ->name('requests.store');

Route::get('/solicitudes/registrada', [PublicRequestController::class, 'confirmation'])
    ->name('requests.confirmation');

Route::get('/consulta', [TrackingController::class, 'form'])->name('tracking.form');

Route::post('/consulta', [TrackingController::class, 'search'])
    ->middleware('throttle:tracking')
    ->name('tracking.search');