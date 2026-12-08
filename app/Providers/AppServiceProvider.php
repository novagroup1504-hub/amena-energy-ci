<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        require_once base_path('app/Helpers/helpers.php');
    }

    public function boot(): void
    {
        //
    }
}
