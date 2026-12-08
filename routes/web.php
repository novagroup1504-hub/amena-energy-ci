<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// App — requires authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', fn () => redirect()->route('dashboard'));

    // Users — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'create', 'store']);
    });

    // Transports — admin + gestionnaire only
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::get('/transports', function () {
            return view('transports.index');
        })->name('transports.index');
        Route::post('/transports', function () {
            // placeholder — implémentation Task 6
            return response()->json(['message' => 'ok']);
        })->name('transports.store');
    });
});
