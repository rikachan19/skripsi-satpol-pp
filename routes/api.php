<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\LaporanPatroliController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/absensi', [AbsensiController::class, 'store']);
Route::post('/laporan-patroli', [LaporanPatroliController::class, 'store']);
