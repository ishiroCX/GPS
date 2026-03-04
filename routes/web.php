<?php

use Illuminate\Support\Facades\Route;
use App\Models\Device;
use App\Http\Controllers\Api\DeviceController as ApiDeviceController;
use App\Http\Controllers\Api\DeviceLocationHistoryController;
use App\Http\Controllers\Web\DeviceController;
use App\Http\Controllers\Web\DeviceDashboardController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\Web\DashboardController::class, 'index'])
        ->middleware(['auth'])
        ->name('dashboard');

    // general map view
    Route::get('/map', [\App\Http\Controllers\Web\MapController::class, 'index'])
        ->middleware(['auth'])
        ->name('map');
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/devices', [DeviceController::class, 'index']);
    Route::get('/devices/create', [DeviceController::class, 'create']);
    Route::post('/devices', [DeviceController::class, 'store']);
    Route::get('/devices/{device}/edit', [DeviceController::class, 'edit'])
        ->whereNumber('device');
    Route::patch('/devices/{device}', [DeviceController::class, 'update'])
        ->whereNumber('device');
    Route::delete('/devices/{device}', [DeviceController::class, 'destroy'])
        ->whereNumber('device');

    Route::get('/devices/{device}', [DeviceDashboardController::class, 'show'])
        ->whereNumber('device');

    Route::prefix('/api')->group(function () {
        Route::get('/devices', [ApiDeviceController::class, 'index']);
        Route::post('/devices', [ApiDeviceController::class, 'store']);
        Route::get('/devices/{device}', [ApiDeviceController::class, 'show'])
            ->whereNumber('device');
        Route::match(['put', 'patch'], '/devices/{device}', [ApiDeviceController::class, 'update'])
            ->whereNumber('device');
        Route::delete('/devices/{device}', [ApiDeviceController::class, 'destroy'])
            ->whereNumber('device');

        Route::get('/devices/{device}/locations', [DeviceLocationHistoryController::class, 'index'])
            ->whereNumber('device');

        // endpoint that returns high‑level dashboard metrics for the
        // authenticated user (or all users, if admin). consumed by AJAX
        // or mobile clients.
        Route::get('/dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);

        // general map locations
        Route::get('/map-locations', [\App\Http\Controllers\Api\MapController::class, 'index']);
    });
});

require __DIR__.'/auth.php';
