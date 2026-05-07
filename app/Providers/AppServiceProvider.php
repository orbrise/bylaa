<?php

namespace App\Providers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\Ad;
use App\Models\BlogCategory;
use App\Models\BlogMenuItem;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Content;
use App\Models\Country;
use App\Models\Package;
use App\Models\PackageOption;
use App\Models\Page;
use App\Models\Setting;
use App\Models\State;
use App\Observers\AdObserver;
use App\Observers\BlogCacheObserver;
use App\Observers\BlogCategoryObserver;
use App\Observers\BlogPostObserver;
use App\Observers\CategoryObserver;
use App\Observers\ContentObserver;
use App\Observers\LocationCacheInvalidationObserver;
use App\Observers\PackageCacheObserver;
use App\Observers\PackageObserver;
use App\Observers\PageObserver;
use App\Observers\SettingLocationCacheObserver;
use App\Services\GeoLocationService;
use App\Services\VersionedCache;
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

        // Singleton so the per-request memo of domain versions is shared
        // across every caller (CacheService, SettingsHelper, controllers, ...).
        $this->app->singleton(VersionedCache::class);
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

        $blogObserver = BlogCacheObserver::class;
        BlogPost::observe($blogObserver);
        BlogCategory::observe($blogObserver);
        BlogMenuItem::observe($blogObserver);

        $packageObserver = PackageCacheObserver::class;
        Package::observe($packageObserver);
        PackageOption::observe($packageObserver);

        // Query-cache invalidation: bump per-bucket QueryCacheService versions when
        // the underlying records change. Runs alongside the VersionedCache observers
        // above so both cache layers stay fresh.
        BlogPost::observe(BlogPostObserver::class);
        BlogCategory::observe(BlogCategoryObserver::class);
        Page::observe(PageObserver::class);
        Package::observe(PackageObserver::class);
        Content::observe(ContentObserver::class);
    }
}
