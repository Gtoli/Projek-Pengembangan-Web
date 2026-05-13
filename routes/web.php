<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\InventoryController;

// Login
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login-proses', [AuthController::class, 'loginProses'])->name('login.post');

// Dashboard Utama (Pastikan hanya ada SATU route /dashboard)
Route::get('/dashboard', [InventoryController::class, 'index'])->name('dashboard');

// Proses Simpan (Pastikan mengarah ke InventoryController)
Route::post('/add-item', [InventoryController::class, 'store'])->name('item.store');