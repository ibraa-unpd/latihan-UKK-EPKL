<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KompetensiController;


// Resource route untuk Perusahaan
Route::resource('perusahaan', PerusahaanController::class);

// Kalau kamu juga punya SiswaController, bisa sekalian didaftarkan
Route::resource('siswa', SiswaController::class);
Route::resource('kompetensi', KompetensiController::class);

Route::get('/', function () {
    return view('dashboard'); // atau 'dashboard' kalau kamu bikin file baru
});