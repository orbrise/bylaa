<?php

namespace App\Providers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\Ad;
use App\Models\Category;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Country;
use App\Models\Setting;
use App\Models\State;
use App\Observers\AdObserver;
use App\Observers\CategoryObserver;
use App\Observers\LocationCacheInvalidationObserver;
use App\Observers\SettingLocationCacheObserver;
use App\Services\GeoLocationService;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GeoLocationService::class, function () {
            $config = config('services.geolocation', []);

            return new GeoLocationService(
                $config['api_url'] ?? 'http://ip-api.com/json/{ip}',
                (int) ($config['cache_ttl_minutes'] ?? 1440)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (file_exists($channels = base_path('routes/channels.php'))) {
            require $channels;
        }

        Broadcast::routes(['middleware' => ['web', 'auth']]);

        // Override Fortify's logout to avoid session()->invalidate() which logs out admin users
        Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
            ->middleware(['web', 'auth:web'])
            ->name('logout');

        Gate::before(function ($user) {
            return method_exists($user, 'hasRole') && $user->hasRole('admin') ? true : null;
        });

        Category::observe(CategoryObserver::class);
        Ad::observe(AdObserver::class);

        $locationObserver = LocationCacheInvalidationObserver::class;
        State::observe($locationObserver);
        City::observe($locationObserver);
        CityArea::observe($locationObserver);
        Country::observe($locationObserver);
        Setting::observe(SettingLocationCacheObserver::class);
    }
}
