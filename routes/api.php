<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\JenisObatController;

use App\Http\Controllers\AntrianPengambilanObatController;
use App\Http\Controllers\EResepController;
use App\Http\Controllers\DetailResepController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('obat', ObatController::class);
Route::apiResource('jenis-obat', JenisObatController::class);

Route::apiResource('antrian-pengambilan-obat', AntrianPengambilanObatController::class);
Route::apiResource('e-resep', EResepController::class);
Route::apiResource('detail-resep', DetailResepController::class);
