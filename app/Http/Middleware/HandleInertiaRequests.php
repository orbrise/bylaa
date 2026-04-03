<?php

namespace App\Http\Middleware;

use App\Helpers\MediaSettingsHelper;
use App\Helpers\ProfileCompletionHelper;
use App\Helpers\SettingsHelper;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Services\BlogService;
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
        if (! str_starts_with($request->path(), 'admin')) {
            $headerCategories = Category::query()
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug', 'icon', 'color'])
                ->unique(fn ($category) => mb_strtolower(trim((string) $category->name)))
                ->values()
                ->take(12)
                ->toArray();

            $footerSettings = [
                'email' => SettingsHelper::get('email'),
                'phone' => SettingsHelper::get('phone'),
                'address' => SettingsHelper::get('address'),
                'footer_message' => SettingsHelper::get('footer_message'),
            ];

            // Visitor IP/location (resolved once per session via SetVisitorLocation middleware)
            // Use for location-based ads and personalization
            $visitorLocation = $request->session()->get('visitor_geo');

            // Top locations (states + cities) for sidebar, footer, and location sections
            $topStates = State::query()
                ->orderByRaw('is_top DESC, sort_order ASC')
                ->orderBy('name')
                ->limit(15)
                ->get(['id', 'name', 'slug'])
                ->map(fn ($s) => ['id' => $s->id, 'name' => $s->name, 'slug' => $s->slug])
                ->values()
                ->toArray();

            $topCities = City::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(25)
                ->get(['id', 'name', 'slug'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
                ->values()
                ->toArray();

            $popularCities = City::query()
                ->orderBy('name')
                ->limit(200)
                ->get(['id', 'name', 'slug'])
                ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
                ->values()
                ->toArray();

            // Top 6 cities of default country for footer LOCATION section
            $defaultCountryId = SettingsHelper::get('country_id') ?? config('app.default_country_id');
            if (! $defaultCountryId && ($first = Country::query()->orderBy('sort_order')->orderBy('name')->first())) {
                $defaultCountryId = $first->id;
            }
            $footerTopCities = [];
            if ($defaultCountryId) {
                $footerTopCities = City::query()
                    ->where('country_id', (int) $defaultCountryId)
                    ->orderByRaw('is_top DESC, sort_order ASC')
                    ->orderBy('name')
                    ->limit(6)
                    ->get(['id', 'name', 'slug'])
                    ->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
                    ->values()
                    ->toArray();
            }

            // locationTree is loaded client-side by LocationList.vue via GET /api/locations-tree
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
            'routes' => $this->getRoutes(),
            'defaultCurrency' => SettingsHelper::getDefaultCurrency(),
            'profileCompletion' => $profileCompletion,
            'headerCategories' => $headerCategories,
            'footerSettings' => $footerSettings,
            'visitorLocation' => $visitorLocation,
            'webLocations' => $webLocations,
            'googlePlaceApiKey' => $googlePlaceApiKey,
            'mediaLimits' => MediaSettingsHelper::getFrontendLimits(),
            'blogMenuItems' => function () use ($request) {
                if (str_starts_with($request->path(), 'admin')) {
                    return [];
                }

                if (! Schema::hasTable('blog_menu_items')) {
                    return [];
                }

                return app(BlogService::class)->menuItemsForWeb();
            },
        ];
    }

    /**
     * Get all named routes for use in Vue components.
     * Automatically collects all named routes from Laravel's route collection.
     *
     * @return array<string, string>
     */
    protected function getRoutes(): array
    {
        $routes = [];

        try {
            $routeCollection = Route::getRoutes();

            foreach ($routeCollection as $route) {
                $name = $route->getName();

                // Only include routes that have names
                if ($name) {
                    // Get the URI template (with placeholders like {slug}, {id}, etc.)
                    $uri = $route->uri();

                    // Ensure URI starts with / if it doesn't already
                    if (! str_starts_with($uri, '/')) {
                        $uri = '/'.$uri;
                    }

                    // Store route name => URI mapping
                    // If duplicate names exist, the last one will override (shouldn't happen with proper naming)
                    $routes[$name] = $uri;
                }
            }

            // Sort routes alphabetically by name for consistency
            ksort($routes);

        } catch (\Exception $e) {
            // Log error but continue with empty array
            // Routes will be empty if collection fails, which is better than crashing
            Log::warning('Failed to get route collection in HandleInertiaRequests: '.$e->getMessage());
        }

        return $routes;
    }
}
