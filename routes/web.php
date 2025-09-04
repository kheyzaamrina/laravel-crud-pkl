<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

// Halaman utama diarahkan ke daftar siswa
Route::get('/', function () {
    return redirect()->route('siswas.index');
});

// Route resource untuk CRUD siswa
Route::resource('siswas', SiswaController::class);
