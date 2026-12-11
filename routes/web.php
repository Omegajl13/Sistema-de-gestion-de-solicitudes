<?php

use App\Http\Controllers\PublicRequestController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceRequestController as AdminServiceRequestController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;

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

    // ---------- Autenticación ----------
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');

    Route::post('/admin/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

// ---------- Panel de administración (requiere sesión) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/indicadores', DashboardController::class)
        ->middleware('can:view-dashboard')
        ->name('dashboard');

    Route::get('/solicitudes', [AdminServiceRequestController::class, 'index'])
        ->name('requests.index');

    Route::get('/solicitudes/{serviceRequest}', [AdminServiceRequestController::class, 'show'])
        ->whereNumber('serviceRequest')
        ->name('requests.show');

    Route::patch('/solicitudes/{serviceRequest}/estado', [AdminServiceRequestController::class, 'updateStatus'])
        ->whereNumber('serviceRequest')
        ->name('requests.status');
});

Route::prefix('solicitud')->name('requests.')->group(function () {
    Route::get('/', [PublicRequestController::class, 'create'])->name('create');
    Route::post('/', [PublicRequestController::class, 'store'])->name('store');
    Route::get('/solicitud/confirmacion', [PublicRequestController::class, 'confirmation'])
    ->name('requests.confirmation');
});

