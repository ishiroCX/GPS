<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;

Route::post('/locations', [LocationController::class, 'store']);