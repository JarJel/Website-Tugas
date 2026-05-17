<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TugasController;

Route::apiResource('dosen', DosenController::class);
Route::apiResource('mata-kuliah', MataKuliahController::class);
Route::apiResource('tugas', TugasController::class);
Route::get('/tugas-data', [TugasController::class, 'index']);
// Route::put('/dosen/{id}', [DosenController::class, 'update']);