<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Khusus Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Route Khusus User yang Sudah Login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Temporary Route untuk Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return "Selamat Datang di Dashboard Admin!";
    })->name('admin.dashboard');
});