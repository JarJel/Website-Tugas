<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\TugasController;
use App\Models\Tugas;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tugas-mahasiswa', [TugasController::class, 'mahasiswa']);
Route::get('/api/tugas-data', function () {
    return Tugas::with('mataKuliah.dosen')->orderBy('deadline', 'asc')->get();
});

Route::get('/dosen', [DosenController::class, 'indexView']);
Route::post('/dosen', [DosenController::class, 'store']);

Route::get('/mata-kuliah', [MataKuliahController::class, 'indexView']);
Route::post('/mata-kuliah', [MataKuliahController::class, 'store']);

Route::get('/tugas', [TugasController::class, 'indexView']);
Route::post('/tugas', [TugasController::class, 'store']);