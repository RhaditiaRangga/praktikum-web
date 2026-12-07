<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::middleware('auth')->group(function () {

    // Daftar buku boleh diakses semua pengguna login
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // Fitur pengelolaan hanya untuk admin
    Route::middleware('can:kelola-buku')->group(function () {

        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);

    });

    Route::resource('buku', BukuController::class)
        ->except('show');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});