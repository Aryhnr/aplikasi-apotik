<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PemesananObatController;
use App\Http\Controllers\Api\ObatController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('obat')->group(function () {
    Route::get('/', [ObatController::class, 'index']);
    Route::get('/{id}', [ObatController::class, 'show']);
});

Route::prefix('pemesanan')->group(function () {
    Route::get('/', [PemesananObatController::class, 'index']);
    Route::post('/', [PemesananObatController::class, 'store']);
    Route::get('/{id}', [PemesananObatController::class, 'show']);
});
