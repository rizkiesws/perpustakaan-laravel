<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;

// Jalur untuk Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login'); // Nama route harus 'login'
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup Rute yang Dilindungi (Harus Login dulu baru bisa akses ini)
Route::middleware(['auth'])->group(function () {
    
    Route::get('/', function () {
        return redirect()->route('buku.index');
    });

    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::resource('peminjaman', PeminjamanController::class);

});