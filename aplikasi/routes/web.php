<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama diarahkan ke login
Route::get('/', function () {
    return redirect()->route('login');
});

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

// Dashboard Pengelola
Route::get('/pengelola/dashboard', function () {
    return view('pengelola.dashboard');
})->middleware('auth');

// Dashboard Penyewa
Route::get('/penyewa/dashboard', function () {
    return view('penyewa.dashboard');
})->middleware('auth');