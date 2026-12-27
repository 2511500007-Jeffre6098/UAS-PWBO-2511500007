<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;

// Login tanpa register: hanya untuk tamu yang belum login (middleware guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [
        AuthController::class,
        'login'
    ])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Semua route di bawah wajib login dulu (middleware auth)
Route::middleware('auth')->group(function () {
    Route::redirect('/', '/buku');

    Route::get('/buku', [
        BukuController::class,
        'index'
    ])->name('buku.index');
    Route::get('/buku/create', [
        BukuController::class,
        'create'
    ])->name('buku.create');
    Route::post('/buku', [
        BukuController::class,
        'store'
    ])->name('buku.store');
    Route::get('/buku/{buku}/edit', [
        BukuController::class,
        'edit'
    ])->name('buku.edit');
    Route::put('/buku/{buku}', [
        BukuController::class,
        'update'
    ])->name('buku.update');
    Route::delete('/buku/{buku}', [
        BukuController::class,
        'destroy'
    ])->name('buku.destroy');
    Route::get('/buku/{buku}', [
        BukuController::class,
        'show'
    ])->name('buku.show');
});
