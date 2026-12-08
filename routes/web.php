<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// App — requires authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Stations — admin + gestionnaire
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::resource('stations', StationController::class)->except(['show']);
        Route::patch('stations/{id}/restore', [StationController::class, 'restore'])->name('stations.restore');
    });

    // Transports — admin + gestionnaire
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::resource('transports', TransportController::class)->except(['destroy']);
        Route::patch('transports/{transport}/validate', [TransportController::class, 'validate'])->name('transports.validate');
        Route::patch('transports/{transport}/cancel', [TransportController::class, 'cancel'])->name('transports.cancel');
    });

    // Users — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'create', 'store']);
    });
});
