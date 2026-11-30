<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('buku.index'));

    Route::resource('buku', BukuController::class)
        ->except('show');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});