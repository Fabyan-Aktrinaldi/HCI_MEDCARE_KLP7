<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\ProfilController;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected
Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
    Route::get('/booking/{doctor}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{doctor}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::delete('/riwayat/{booking}', [RiwayatController::class, 'cancel'])->name('riwayat.cancel');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/dokter/{doctor}', [DokterController::class, 'show'])->name('dokter.show');
    Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
});