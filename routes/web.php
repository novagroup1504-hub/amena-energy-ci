<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StationController;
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
        Route::get('/transports', function () {
            return view('transports.index');
        })->name('transports.index');
        Route::post('/transports', function () {
            return response()->json(['message' => 'ok']);
        })->name('transports.store');
    });

    // Users — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'create', 'store']);
    });
});
