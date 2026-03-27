<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::apiResource('asets', App\Http\Controllers\Api\AsetController::class);
Route::apiResource('kategoris', App\Http\Controllers\Api\KategoriController::class);
Route::apiResource('lokasis', App\Http\Controllers\Api\LokasiController::class);
Route::apiResource('permintaan_perbaikans', App\Http\Controllers\Api\Permintaan_perbaikanController::class);
Route::apiResource('penanggung_jawabs', App\Http\Controllers\Api\Penanggung_jawabController::class);
Route::apiResource('pemeliharaans', App\Http\Controllers\Api\PemeliharaanController::class);

Route::post('login', [App\Http\Controllers\AuthController::class, 'login']);
Route::post('register', [App\Http\Controllers\AuthController::class, 'register']);
