<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JajananController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\OrangController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class,'index'])
    ->middleware('auth')->name('dashboard');

Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Resource routes
Route::resource('jajanans', JajananController::class)
    ->middleware('auth')
    ->names('jajanans');

Route::resource('pengeluarans', PengeluaranController::class)
    ->except(['show']) // Hapus method show agar tidak error
    ->middleware('auth')
    ->names('pengeluarans');

Route::resource('orangs', OrangController::class)
    ->middleware('auth')
    ->names('orangs');

// Route khusus grafik
Route::get('/pengeluarans/grafik', [PengeluaranController::class, 'grafik'])
    ->name('pengeluarans.grafik')
    ->middleware('auth');