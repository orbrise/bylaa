<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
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

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $request->user(),
                'admin' => $request->user('admin'),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'routes' => $this->getRoutes(),
        ];
    }

    /**
     * Get all named routes for use in Vue components.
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
                if ($name) {
                    // Get the URI template (with placeholders)
                    $uri = $route->uri();
                    
                    // Ensure URI starts with / if it doesn't already
                    if (!str_starts_with($uri, '/')) {
                        $uri = '/' . $uri;
                    }
                    
                    $routes[$name] = $uri;
                }
            }
        } catch (\Exception $e) {
            // If route collection fails, use fallback
            $routes = $this->getFallbackRoutes();
        }
        
        // Always merge with fallback routes to ensure admin routes are included
        // This handles cases where routes might not be fully loaded yet
        // Dynamic routes override fallback routes if they exist
        $fallbackRoutes = $this->getFallbackRoutes();
        $routes = array_merge($fallbackRoutes, $routes);

        return $routes;
    }

    /**
     * Fallback routes if route collection fails.
     *
     * @return array<string, string>
     */
    protected function getFallbackRoutes(): array
    {
        return [
            // Admin routes
            'admin.login' => '/admin/login',
            'admin.login.store' => '/admin/login',
            'admin.logout' => '/admin/logout',
            'admin.dashboard' => '/admin/dashboard',
            
            // Admin Users routes
            'admin.users.index' => '/admin/users',
            'admin.users.roles' => '/admin/users/roles',
            
            // Admin Customers routes
            'admin.customers.index' => '/admin/customers',
            
            // Admin Categories routes
            'admin.categories.index' => '/admin/categories',
            'admin.categories.show' => '/admin/categories/{category}',
            'admin.categories.subcategories.store' => '/admin/categories/{category}/subcategories',
            'admin.categories.subcategories.update' => '/admin/categories/{category}/subcategories/{subcategory}',
            'admin.categories.subcategories.destroy' => '/admin/categories/{category}/subcategories/{subcategory}',
            'admin.categories.attributes' => '/admin/categories/{category}/attributes',
            'admin.categories.attributes.store' => '/admin/categories/{category}/attributes',
            'admin.categories.attributes.update' => '/admin/categories/{category}/attributes/{attribute}',
            'admin.categories.attributes.destroy' => '/admin/categories/{category}/attributes/{attribute}',
            'admin.attributes.index' => '/admin/attributes',
            
            // Admin Ads routes
            'admin.ads.index' => '/admin/ads',
            
            // Admin Settings routes
            'admin.settings.index' => '/admin/settings',
            
            // Web routes
            'home' => '/',
            'category' => '/category/{slug?}',
            'ad.details' => '/ad/{slug}',
            'my-profile' => '/my-profile',
            'upgrade-account' => '/my-account/upgrade',
            'post' => '/post',
            'my-account' => '/my-account',
            'my-account.my-ads' => '/my-account/my-ads',
            'my-account.upgrade' => '/my-account/upgrade',
            'my-account.notifications' => '/my-account/notifications',
            'my-account.messages' => '/my-account/messages',
            'my-account.wallet' => '/my-account/wallet',
            'my-account.reviews' => '/my-account/reviews',
            'my-account.settings' => '/my-account/settings',
            'my-account.wishlist' => '/my-account/wishlist',
            'my-account.favorites' => '/my-account/favorites',
            
            // Ad creation routes
            'ads.init' => '/ads/init',
            'ads.save-step' => '/ads/save-step',
            'ads.draft' => '/ads/draft',
            'ads.category-attributes' => '/ads/category-attributes',
            'ads.upload-images' => '/ads/upload-images',
            'ads.remove-image' => '/ads/remove-image',
            'ads.store' => '/ads/store',
            
            // Wishlist routes
            'wishlist.toggle' => '/wishlist/toggle/{ad}',
            'wishlist.status' => '/wishlist/status',
            'wishlist.destroy' => '/wishlist/{ad}',
            
            // Auth routes
            'login' => '/login',
            'register' => '/register',
            'logout' => '/logout',
            'dashboard' => '/dashboard',
        ];
    }
}
