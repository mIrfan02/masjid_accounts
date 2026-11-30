<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Load global helpers
        require_once app_path('helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Role permissions switch. While PERMISSIONS_ENABLED=false (default), every logged-in user
        // can see and open every module. Set PERMISSIONS_ENABLED=true in .env to turn the role
        // permissions back on once the system is ready.
        Gate::before(fn ($user, $ability) => config('app.permissions_enabled') ? null : true);
    }
}
