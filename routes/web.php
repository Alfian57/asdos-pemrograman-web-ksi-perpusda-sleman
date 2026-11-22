<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

// Route untuk menampilkan halaman welcome
Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::middleware('auth')->group(function () {
    // Route untuk menampilkan halaman beranda
    Route::get('/beranda', [BerandaController::class, 'beranda'])->name('beranda');

    // Route untuk menampilkan daftar buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku');

    // Route untuk menampilkan halaman tentang kami
    Route::get('/tentang-kami', [BerandaController::class, 'tentangKami'])->name('tentang-kami');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
