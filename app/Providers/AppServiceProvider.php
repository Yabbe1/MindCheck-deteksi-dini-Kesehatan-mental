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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // =========================================================================
        // [FITUR SECURITY - AUTHORIZATION]: Mendaftarkan Policy
        // Menghubungkan model HasilScreening dengan HasilScreeningPolicy
        // =========================================================================
        Gate::policy(\App\Models\HasilScreening::class, \App\Policies\HasilScreeningPolicy::class);
    }
}
