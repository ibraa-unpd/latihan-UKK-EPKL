<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\SiswaController;



// Resource route untuk Perusahaan
Route::resource('perusahaan', PerusahaanController::class);

// Kalau kamu juga punya SiswaController, bisa sekalian didaftarkan
Route::resource('siswa', SiswaController::class);