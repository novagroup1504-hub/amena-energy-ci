<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\CiterneController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Ping public : garde la base Supabase active (anti-pause) et réveille la machine.
// Appelé par une tâche planifiée (GitHub Actions). Exécute une vraie requête.
Route::get('/ping', function () {
    try {
        $count = DB::table('users')->count();
        return response()->json([
            'status' => 'ok',
            'db'     => 'up',
            'users'  => $count,
            'time'   => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error', 'db' => 'down'], 503);
    }
})->name('ping');

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// App — requires authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Citernes — admin only (gestion) + tous peuvent voir pour sélection
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('citernes', CiterneController::class)->except(['show']);
        Route::patch('citernes/{id}/restore', [CiterneController::class, 'restore'])->name('citernes.restore');
    });

    // Stations — admin + gestionnaire
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::resource('stations', StationController::class)->except(['show']);
        Route::patch('stations/{id}/restore', [StationController::class, 'restore'])->name('stations.restore');
    });

    // Transports — admin + gestionnaire
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::resource('transports', TransportController::class)->except(['destroy', 'edit', 'update']);
        Route::get('transports/{transport}/edit', [TransportController::class, 'edit'])
            ->middleware('edit_window:transport')
            ->name('transports.edit');
        Route::put('transports/{transport}', [TransportController::class, 'update'])
            ->middleware('edit_window:transport')
            ->name('transports.update');
        Route::patch('transports/{transport}/validate', [TransportController::class, 'validate'])->name('transports.validate');
        Route::patch('transports/{transport}/cancel', [TransportController::class, 'cancel'])->name('transports.cancel');
        Route::delete('transports/{transport}', [TransportController::class, 'destroy'])
            ->middleware('edit_window:transport')
            ->name('transports.destroy');
    });

    // Expenses — comptable peut voir, gestionnaire+admin peut modifier
    Route::middleware(['role:admin|gestionnaire|comptable'])->group(function () {
        Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    });
    Route::middleware(['role:admin|gestionnaire'])->group(function () {
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    });

    // Expense categories — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('expense-categories', ExpenseCategoryController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });

    // Documents — tous les rôles peuvent voir et téléverser
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
        Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    });

    // Reports — comptable + admin + gestionnaire
    Route::middleware(['role:admin|gestionnaire|comptable'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::get('/reports/export/csv/transports', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
        Route::get('/reports/export/csv/financier', [ReportController::class, 'exportFinancialCsv'])->name('reports.export-financial-csv');
    });

    // Audit log — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
    });

    // Users — admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    });
});
