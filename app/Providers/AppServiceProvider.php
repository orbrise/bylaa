<?php

namespace App\Providers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;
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
        // Override Fortify's logout to avoid session()->invalidate() which logs out admin users
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
            ->middleware(['web', 'auth:web'])
            ->name('logout');
    }
}
