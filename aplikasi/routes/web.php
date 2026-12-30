<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;

// Halaman beranda (publik)
Route::get('/', [BerandaController::class, 'index'])
    ->name('beranda');

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Halaman registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Proses registrasi
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Halaman yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Arahkan ke dashboard sesuai role
    Route::get('/dashboard', [DashboardController::class, 'arahkan'])
        ->name('dashboard');

    // Dashboard Pengelola (admin dan penyedia)
    Route::get('/pengelola/dashboard', [DashboardController::class, 'pengelola'])
        ->name('pengelola.dashboard');

    // Dashboard Penyewa
    Route::get('/penyewa/dashboard', [DashboardController::class, 'penyewa'])
        ->name('penyewa.dashboard');

    // Profil pengguna
    Route::get('/profil', [ProfilController::class, 'show'])
        ->name('profil');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password');
});