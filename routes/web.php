<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KomentarController;

// --- Rute Publik ---
Route::get('/', [ProdukController::class, 'index'])->name('home');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');

// --- Rute Auth ---
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'postLogin']);
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Rute User (Sudah Login) ---
Route::middleware('auth')->group(function () {
    Route::post('/produk/{id}/komentar', [KomentarController::class, 'store'])->name('komentar.store');
});

// --- Rute Admin (Hanya Role Admin) ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/produk', [AdminController::class, 'index'])->name('admin.produk.index');
    
    // DETAIL & BALAS ULASAN
    Route::get('/produk/{id}/ulasan', [AdminController::class, 'showUlasan'])->name('admin.produk.ulasan');
    Route::post('/komentar/{id}/balas', [AdminController::class, 'balasKomentar'])->name('admin.komentar.balas');
    Route::delete('/komentar/{id}', [AdminController::class, 'destroyKomentar'])->name('admin.komentar.destroy');
    
    // CRUD PRODUK
    Route::get('/produk/create', [AdminController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk', [AdminController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/{id}/edit', [AdminController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [AdminController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [AdminController::class, 'destroy'])->name('admin.produk.destroy');
});