<?php

namespace App\Http\Middleware;

use App\Helpers\MediaSettingsHelper;
use App\Helpers\ProfileCompletionHelper;
use App\Helpers\SettingsHelper;
use App\Services\BlogService;
use App\Services\CacheService;
use App\Services\VersionedCache;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

        $user = $request->user();
        $isAdminPath = str_starts_with($request->path(), 'admin');

        $admin = $request->user('admin');
        $adminShowAllModules = $admin
            ? $admin->hasRole('Super Admin') || $admin->hasRole('Admin') || $admin->hasRole('admin')
            : false;

        return [
            ...parent::share($request),
            // Fresh on every Inertia request (avoids stale <meta csrf-token> → 419 on XHR/fetch)
            'csrfToken' => fn () => csrf_token(),
            'ads_count' => fn () => $this->getAccountSidebarValue($user, 'ads_count'),
            'wallet_balance' => fn () => $this->getAccountSidebarValue($user, 'wallet_balance'),
            'wallet_currency' => fn () => $this->getAccountSidebarValue($user, 'wallet_currency'),
            'messages_count' => fn () => $this->getAccountSidebarValue($user, 'messages_count'),
            'followers_count' => fn () => $this->getAccountSidebarValue($user, 'followers_count'),
            'favorites_count' => fn () => $this->getAccountSidebarValue($user, 'favorites_count'),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'import_errors' => fn () => $request->session()->get('import_errors', []),
                'bulk_errors' => fn () => $request->session()->get('bulk_errors', []),
                'search_alert_action' => fn () => $request->session()->get('search_alert_action'),
            ],
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $user ? array_merge($user->toArray(), [
                    'profile_image_url' => $user->profile_image_url,
                ]) : null,
                'admin' => $admin ? array_merge(
                    $admin->loadMissing(['roles:id,name'])->toArray(),
                    [
                        'permissions' => $admin->getPermissionNames(),
                        'show_all_modules' => $adminShowAllModules,
                    ]
                ) : null,
                'isPremium' => $user && $user instanceof \App\Models\User
                    && $user->activeSubscription?->isActive(),
            ],
            'adminPermissions' => fn () => $request->user('admin')?->getPermissionNames() ?? [],
            'adminIsSuperAdmin' => fn () => (bool) $request->user('admin')?->hasRole('Super Admin'),
            'cartCount' => fn () => $this->getCartCount($user),
            'unreadNotificationCount' => fn () => $this->getUnreadNotificationCount($user),
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'routes' => fn () => $this->getRoutes($request),
            'webCountrySlug' => fn () => $isAdminPath
                ? null
                : $request->attributes->get('web_country_slug'),
            'webMarket' => fn () => $isAdminPath
                ? null
                : ($request->attributes->get('web_market') ?? 'root'),
            'defaultSiteEnabled' => fn () => (bool) config('web.default_site_enabled', true),
            'defaultCountrySlug' => fn () => (string) config('web.default_country_slug', 'pk'),
            'defaultCurrency' => fn () => SettingsHelper::getDefaultCurrency(),
            'profileCompletion' => fn () => $this->getProfileCompletion($user),
            'headerCategories' => fn () => $isAdminPath ? [] : app(CacheService::class)->getHeaderCategories(),
            'footerSettings' => fn () => $isAdminPath ? [] : app(VersionedCache::class)->remember(
                VersionedCache::DOMAIN_SETTINGS,
                'inertia.footer',
                86400,
                static fn (): array => [
                    'email' => SettingsHelper::get('email'),
                    'phone' => SettingsHelper::get('phone'),
                    'address' => SettingsHelper::get('address'),
                    'footer_message' => SettingsHelper::get('footer_message'),
                    'footer_copyright' => SettingsHelper::get('footer_copyright'),
                ],
            ),
            'visitorLocation' => fn () => $isAdminPath ? null : $request->session()->get('visitor_geo'),
            'webLocations' => fn () => $this->getWebLocations($isAdminPath),
            'googlePlaceApiKey' => fn () => $isAdminPath ? null : config('services.google.place_api_key'),
            'mediaLimits' => fn () => MediaSettingsHelper::getFrontendLimits(),
            'blogMenuItems' => function () use ($request) {
                if (str_starts_with($request->path(), 'admin')) {
                    return [];
                }

                if (! Schema::hasTable('blog_menu_items')) {
                    return [];
                }

                return app(VersionedCache::class)->remember(
                    VersionedCache::DOMAIN_BLOG,
                    'menu.web',
                    86400,
                    static fn () => app(BlogService::class)->menuItemsForWeb(),
                );
            },
        ];
    }

    protected function getCartCount(mixed $user): int
    {
        if (! $user instanceof \App\Models\User) {
            return 0;
        }

        return (int) \App\Models\Cart::where('user_id', $user->id)->count();
    }

    protected function getUnreadNotificationCount(mixed $user): int
    {
        if (! $user instanceof \App\Models\User) {
            return 0;
        }

        try {
            $query = $user->notifications()->whereNull('read_at');
            if (Schema::hasColumn('notifications', 'deleted_at')) {
                $query = $query->whereNull('deleted_at');
            }

            return (int) $query->count();
        } catch (\Throwable $e) {
            Log::warning('Failed to get unread notification count: '.$e->getMessage());

            return 0;
        }
    }

    protected function getProfileCompletion(mixed $user): mixed
    {
        if (! $user instanceof \App\Models\User) {
            return null;
        }

        try {
            $user->loadMissing('activeSubscription.subscription', 'address');

            return ProfileCompletionHelper::calculate($user);
        } catch (\Throwable $e) {
            Log::warning('Failed to calculate profile completion: '.$e->getMessage());

            return null;
        }
    }

    /**
     * @return array{topStates: array<mixed>, topCities: array<mixed>, popularCities: array<mixed>, footerTopCities: array<mixed>}
     */
    protected function getWebLocations(bool $isAdminPath): array
    {
        if ($isAdminPath) {
            return [
                'topStates' => [],
                'topCities' => [],
                'popularCities' => [],
                'footerTopCities' => [],
            ];
        }

        $payload = app(CacheService::class)->getWebLocations();

        return [
            'topStates' => $payload['topStates'] ?? [],
            'topCities' => $payload['topCities'] ?? [],
            'popularCities' => $payload['popularCities'] ?? [],
            'footerTopCities' => $payload['footerTopCities'] ?? [],
        ];
    }

    protected function getAccountSidebarValue(mixed $user, string $key): mixed
    {
        if (! $user instanceof \App\Models\User) {
            return null;
        }

        static $cacheByUserId = [];
        if (! array_key_exists($user->id, $cacheByUserId)) {
            $cacheByUserId[$user->id] = app(\App\Services\AccountService::class)->getSidebarCounts($user);
        }
        $sidebar = $cacheByUserId[$user->id];

        return $sidebar[$key] ?? null;
    }

    /**
     * Get named routes for use in Vue components (via useRoute).
     * Public web responses omit admin-prefixed route names to shrink the Inertia payload.
     *
     * The full name→uri map only changes on deploy, so it's cached under the 'settings'
     * domain (busted by `cache:bust-version`). The request-specific filtering is cheap
     * and stays per-request.
     *
     * @return array<string, string>
     */
    protected function getRoutes(Request $request): array
    {
        $routes = app(VersionedCache::class)->remember(
            VersionedCache::DOMAIN_SETTINGS,
            'inertia.routes.all',
            86400,
            static function (): array {
                $out = [];
                try {
                    foreach (Route::getRoutes() as $route) {
                        $name = $route->getName();
                        if (! $name) {
                            continue;
                        }
                        $uri = $route->uri();
                        if (! str_starts_with($uri, '/')) {
                            $uri = '/'.$uri;
                        }
                        $out[$name] = $uri;
                    }
                    ksort($out);
                } catch (\Exception $e) {
                    Log::warning('Failed to get route collection in HandleInertiaRequests: '.$e->getMessage());
                }

                return $out;
            }
        );

        return $this->filterRoutesForRequest($routes, $request);
    }

    /**
     * @param  array<string, string>  $routes
     * @return array<string, string>
     */
    protected function filterRoutesForRequest(array $routes, Request $request): array
    {
        if (str_starts_with($request->path(), 'admin')) {
            return $routes;
        }

        $routes = array_filter(
            $routes,
            static fn (string $uri, string $name): bool => ! str_starts_with($name, 'admin.'),
            ARRAY_FILTER_USE_BOTH
        );

        $defaultSiteOn = config('web.default_site_enabled', true);
        $isCountry = $request->attributes->get('web_market') === 'country';
        $slug = $request->attributes->get('web_country_slug');

        if ($isCountry && is_string($slug) && $slug !== '') {
            return $this->stripCountryRouteNamesForFrontend($routes, $slug);
        }

        if (! $defaultSiteOn) {
            return $this->stripCountryRouteNamesForFrontend(
                $routes,
                (string) config('web.default_country_slug', 'pk')
            );
        }

        return array_filter(
            $routes,
            static fn (string $uri, string $name): bool => ! str_starts_with($name, 'country.'),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * Expose country-prefixed routes under short names for useRoute() (e.g. country.home → home).
     *
     * @param  array<string, string>  $routes
     * @return array<string, string>
     */
    protected function stripCountryRouteNamesForFrontend(array $routes, string $slug): array
    {
        $out = [];

        foreach ($routes as $name => $uri) {
            if (! str_starts_with($name, 'country.')) {
                continue;
            }

            $short = substr($name, strlen('country.'));
            $path = str_replace('{country_slug}', $slug, $uri);

            if (! str_starts_with($path, '/')) {
                $path = '/'.$path;
            }

            $out[$short] = $path;
        }

        ksort($out);

        return $out;
    }
}
