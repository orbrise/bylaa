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

        // Number of items in the user's cart (one row = one item: subscription, ad batch, or ad selection)
        $cartCount = 0;
        if ($user && $user instanceof \App\Models\User) {
            $cartCount = (int) \App\Models\Cart::where('user_id', $user->id)->count();
        }

        // Unread notification count for header bell (excludes soft-deleted when column exists)
        $unreadNotificationCount = 0;
        if ($user && $user instanceof \App\Models\User) {
            try {
                $query = $user->notifications()->whereNull('read_at');
                if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'deleted_at')) {
                    $query = $query->whereNull('deleted_at');
                }
                $unreadNotificationCount = (int) $query->count();
            } catch (\Throwable $e) {
                Log::warning('Failed to get unread notification count: '.$e->getMessage());
            }
        }

        // Only load subscription for regular users (not admins)
        $profileCompletion = null;
        if ($user && $user instanceof \App\Models\User) {
            try {
                $user->load('activeSubscription.subscription', 'address');
                // Calculate profile completion for authenticated users
                $profileCompletion = ProfileCompletionHelper::calculate($user);
            } catch (\Exception $e) {
                // If loading fails, continue without subscription
                Log::warning('Failed to load user subscription: '.$e->getMessage());
            }
        }

        $headerCategories = [];
        $footerSettings = [];
        $visitorLocation = null;
        $googlePlaceApiKey = null;
        $locationTree = [];
        if (! str_starts_with($request->path(), 'admin')) {
            $cache = app(CacheService::class);
            $versioned = app(VersionedCache::class);
            $headerCategories = $cache->getHeaderCategories();

            // Footer settings rarely change; cache them via the 'settings' domain so
            // we avoid five SettingsHelper calls per request.
            $footerSettings = $versioned->remember(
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
            );

            // Visitor IP/location (resolved once per session via SetVisitorLocation middleware)
            // Use for location-based ads and personalization
            $visitorLocation = $request->session()->get('visitor_geo');

            $webLocationsPayload = $cache->getWebLocations();
            $topStates = $webLocationsPayload['topStates'];
            $topCities = $webLocationsPayload['topCities'];
            $popularCities = $webLocationsPayload['popularCities'];
            $footerTopCities = $webLocationsPayload['footerTopCities'];

            $locationTree = $cache->getLocationsTreePayload()['locationTree'];
            $googlePlaceApiKey = config('services.google.place_api_key');
        } else {
            $topStates = [];
            $topCities = [];
            $popularCities = [];
            $footerTopCities = [];
        }

        $webLocations = [
            'topStates' => $topStates ?? [],
            'topCities' => $topCities ?? [],
            'popularCities' => $popularCities ?? [],
            'footerTopCities' => $footerTopCities ?? [],
            'locationTree' => $locationTree,
        ];

        // My Account sidebar counts (wallet, ads, messages, followers, favorites) — shared for all authenticated users
        // so the profile panel (opened from any page via mobile nav) can display correct counts
        $ads_count = null;
        $wallet_balance = null;
        $wallet_currency = null;
        $messages_count = null;
        $followers_count = null;
        $favorites_count = null;
        if ($user && $user instanceof \App\Models\User) {
            $accountSidebar = app(\App\Services\AccountService::class)->getSidebarCounts($user);
            $ads_count = $accountSidebar['ads_count'];
            $wallet_balance = $accountSidebar['wallet_balance'];
            $wallet_currency = $accountSidebar['wallet_currency'];
            $messages_count = $accountSidebar['messages_count'];
            $followers_count = $accountSidebar['followers_count'];
            $favorites_count = $accountSidebar['favorites_count'];
        }

        $admin = $request->user('admin');

        $adminShowAllModules = false;
        if ($admin) {
            $adminShowAllModules =
                $admin->hasRole('Super Admin')
                || $admin->hasRole('Admin')
                || $admin->hasRole('admin');
        }

        return [
            ...parent::share($request),
            // Fresh on every Inertia request (avoids stale <meta csrf-token> → 419 on XHR/fetch)
            'csrfToken' => fn () => csrf_token(),
            'ads_count' => $ads_count,
            'wallet_balance' => $wallet_balance,
            'wallet_currency' => $wallet_currency,
            'messages_count' => $messages_count,
            'followers_count' => $followers_count,
            'favorites_count' => $favorites_count,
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
                    && $user->activeSubscription
                    && $user->activeSubscription->isActive(),
            ],
            'adminPermissions' => fn () => $request->user('admin')?->getPermissionNames() ?? [],
            'adminIsSuperAdmin' => fn () => (bool) $request->user('admin')?->hasRole('Super Admin'),
            'cartCount' => $cartCount,
            'unreadNotificationCount' => $unreadNotificationCount,
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'routes' => $this->getRoutes($request),
            'webCountrySlug' => fn () => str_starts_with($request->path(), 'admin')
                ? null
                : $request->attributes->get('web_country_slug'),
            'webMarket' => fn () => str_starts_with($request->path(), 'admin')
                ? null
                : ($request->attributes->get('web_market') ?? 'root'),
            'defaultSiteEnabled' => fn () => (bool) config('web.default_site_enabled', true),
            'defaultCountrySlug' => fn () => (string) config('web.default_country_slug', 'pk'),
            'defaultCurrency' => SettingsHelper::getDefaultCurrency(),
            'profileCompletion' => $profileCompletion,
            'headerCategories' => $headerCategories,
            'footerSettings' => $footerSettings,
            'visitorLocation' => $visitorLocation,
            'webLocations' => $webLocations,
            'googlePlaceApiKey' => $googlePlaceApiKey,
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

    /**
     * Get named routes for use in Vue components (via useRoute).
     * Public web responses omit admin-prefixed route names to shrink the Inertia payload.
     *
     * The full collection rarely changes (only on deploy), so we cache the
     * filtered output keyed by the request signature: admin vs country-slug
     * vs default site. Saves the per-request loop + ksort over hundreds of names.
     *
     * @return array<string, string>
     */
    protected function getRoutes(Request $request): array
    {
        $isAdmin = str_starts_with($request->path(), 'admin');
        $market = $request->attributes->get('web_market') ?? 'root';
        $countrySlug = (string) ($request->attributes->get('web_country_slug') ?? '');
        $defaultSiteOn = (bool) config('web.default_site_enabled', true);

        $signature = $isAdmin
            ? 'admin'
            : sprintf('public.%s.%s.%s', $market, $countrySlug, $defaultSiteOn ? '1' : '0');

        return app(VersionedCache::class)->remember(
            'routes',
            'inertia.'.$signature,
            3600,
            function () use ($request) {
                $routes = [];

                try {
                    $routeCollection = Route::getRoutes();

                    foreach ($routeCollection as $route) {
                        $name = $route->getName();

                        if ($name) {
                            $uri = $route->uri();

                            if (! str_starts_with($uri, '/')) {
                                $uri = '/'.$uri;
                            }

                            $routes[$name] = $uri;
                        }
                    }

                    ksort($routes);
                } catch (\Exception $e) {
                    Log::warning('Failed to get route collection in HandleInertiaRequests: '.$e->getMessage());
                }

                return $this->filterRoutesForRequest($routes, $request);
            }
        );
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
