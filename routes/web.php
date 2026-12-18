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
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{buku}/cover', [BukuController::class, 'downloadCover'])->name('buku.cover.download');
    Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');

    // Route untuk menampilkan halaman tentang kami
    Route::get('/tentang-kami', [BerandaController::class, 'tentangKami'])->name('tentang-kami');

    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
