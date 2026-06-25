<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Forces Bootstrap 5 pagination views across the entire application.
     * Without this, Laravel 12 defaults to Tailwind CSS pagination which
     * conflicts with Bootstrap 5 used in the front-end assets.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
