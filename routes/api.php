<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/barangs', [BarangController::class, 'index']);
Route::post('/barangs', [BarangController::class, 'store']);
Route::get('/barangs/{id}', [BarangController::class, 'show']);
Route::put('/barangs/{id}', [BarangController::class, 'update']);
Route::delete('/barangs/{id}', [BarangController::class, 'destroy']);