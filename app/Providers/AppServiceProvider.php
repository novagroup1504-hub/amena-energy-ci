<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\Transport;
use App\Observers\ExpenseObserver;
use App\Observers\TransportObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once base_path('app/Helpers/helpers.php');
    }

    public function boot(): void
    {
        Transport::observe(TransportObserver::class);
        Expense::observe(ExpenseObserver::class);
    }
}
