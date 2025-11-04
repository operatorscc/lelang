<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RajaOngkirController;

// API Routes
Route::prefix('v1')->group(function () {
    Route::get('/rajaongkir/provinces', [RajaOngkirController::class, 'getProvinces']);
    Route::get('/rajaongkir/cities', [RajaOngkirController::class, 'getCities']);
    Route::post('/rajaongkir/shipping-cost', [RajaOngkirController::class, 'getShippingCost']);
});