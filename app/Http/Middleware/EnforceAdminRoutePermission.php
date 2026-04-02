<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\RedirectsAdminPermissionDenied;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceAdminRoutePermission
{
    use RedirectsAdminPermissionDenied;

    /**
     * Routes that only require an authenticated admin (e.g. own profile / password).
     *
     * @var list<string>
     */
    protected array $except = [
        'admin.profile.edit',
        'admin.profile.update',
        'admin.account-settings',
        'admin.account-settings.password',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->hasRole('Super Admin')) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if (! $routeName || str_starts_with($routeName, 'admin.') === false) {
            return $next($request);
        }

        if (in_array($routeName, $this->except, true)) {
            return $next($request);
        }

        $required = $this->requiredPermissions($routeName);

        if ($required === []) {
            return $next($request);
        }

        if ($required === null || ! $admin->hasAnyPermission($required)) {
            $message = $required === null
                ? 'This page is not available for your account.'
                : 'You do not have permission to access this page.';

            return $this->redirectPermissionDenied($request, $message);
        }

        return $next($request);
    }

    /**
     * @return list<string>|null null = deny (unknown route); empty list = allow
     */
    protected function requiredPermissions(string $name): ?array
    {
        return match ($name) {
            'admin.dashboard' => ['View Dashboard'],

            'admin.users.index', 'admin.users.show' => ['View Admin Users'],
            'admin.users.create', 'admin.users.store' => ['Create Admin Users'],
            'admin.users.edit', 'admin.users.update' => ['Edit Admin Users'],
            'admin.users.destroy' => ['Delete Admin Users'],

            'admin.users.roles', 'admin.users.roles.show' => ['View Roles'],
            'admin.users.roles.create', 'admin.users.roles.store' => ['Create Roles'],
            'admin.users.roles.edit', 'admin.users.roles.update' => ['Edit Roles'],

            'admin.orders.index', 'admin.orders.show' => ['View Orders'],

            'admin.customers.index', 'admin.customers.show' => ['View Customers'],
            'admin.customers.edit', 'admin.customers.update-subscription' => ['Edit Customers'],

            'admin.wallets.index',
            'admin.wallets.search-users',
            'admin.wallets.get-wallet-by-user',
            'admin.wallets.transactions' => ['View Wallets'],
            'admin.wallets.topup',
            'admin.wallets.transfer',
            'admin.wallets.toggle-status' => ['Manage Wallets'],

            'admin.transfer-requests.index' => ['View Transfer Requests'],
            'admin.transfer-requests.accept',
            'admin.transfer-requests.reject' => ['Manage Transfer Requests'],

            'admin.wallet-transactions.index' => ['View Wallet Transactions'],

            'admin.categories.index',
            'admin.categories.show',
            'admin.categories.order' => ['View Categories'],
            'admin.categories.create',
            'admin.categories.store' => ['Create Categories'],
            'admin.categories.edit',
            'admin.categories.update',
            'admin.categories.subcategories.create',
            'admin.categories.subcategories.store',
            'admin.categories.subcategories.edit',
            'admin.categories.subcategories.update' => ['Edit Categories'],
            'admin.categories.destroy',
            'admin.categories.subcategories.destroy' => ['Delete Categories'],
            'admin.categories.order.update',
            'admin.categories.bulk-update' => ['Edit Categories'],

            'admin.categories.custom-fields' => ['View Custom Fields'],
            'admin.categories.custom-fields.create',
            'admin.categories.custom-fields.store' => ['Manage Custom Fields'],
            'admin.categories.custom-fields.edit',
            'admin.categories.custom-fields.update',
            'admin.categories.custom-fields.toggle-highlighted' => ['Manage Custom Fields'],
            'admin.categories.custom-fields.destroy' => ['Manage Custom Fields'],

            'admin.custom-fields.index' => ['View Custom Fields'],

            'admin.ads.index',
            'admin.ads.show' => ['View Ads'],
            'admin.ads.create',
            'admin.ads.store' => ['Create Ads'],
            'admin.ads.edit',
            'admin.ads.update' => ['Edit Ads'],
            'admin.ads.destroy' => ['Delete Ads'],

            'admin.packages.index',
            'admin.packages.show' => ['View Packages'],
            'admin.packages.create',
            'admin.packages.store' => ['Create Packages'],
            'admin.packages.edit',
            'admin.packages.update',
            'admin.packages.bulk-update' => ['Edit Packages'],
            'admin.packages.destroy' => ['Delete Packages'],

            'admin.pages.index',
            'admin.pages.show' => ['View Pages'],
            'admin.pages.create',
            'admin.pages.store' => ['Create Pages'],
            'admin.pages.edit',
            'admin.pages.update' => ['Edit Pages'],
            'admin.pages.destroy' => ['Delete Pages'],

            'admin.blogs.index',
            'admin.blogs.show' => ['View Blogs'],
            'admin.blogs.create',
            'admin.blogs.store' => ['Create Blogs'],
            'admin.blogs.edit',
            'admin.blogs.update',
            'admin.blogs.publish-status' => ['Edit Blogs'],
            'admin.blogs.destroy' => ['Delete Blogs'],

            'admin.content.default',
            'admin.content.options.subcategories',
            'admin.content.options.states',
            'admin.content.options.cities' => ['View Content'],
            'admin.content.default.update',
            'admin.content.update-or-create',
            'admin.content.store',
            'admin.content.update' => ['Edit Content'],

            'admin.subscriptions.index',
            'admin.subscriptions.show' => ['View Subscriptions'],
            'admin.subscriptions.create',
            'admin.subscriptions.store',
            'admin.subscriptions.edit',
            'admin.subscriptions.update',
            'admin.subscriptions.toggle-status' => ['Manage Subscriptions'],
            'admin.subscriptions.destroy' => ['Manage Subscriptions'],

            'admin.notifications.index',
            'admin.notifications.show',
            'admin.notifications.email-logs',
            'admin.notifications.templates',
            'admin.notifications.templates.get' => ['View Notifications'],
            'admin.notifications.create',
            'admin.notifications.store',
            'admin.notifications.send',
            'admin.notifications.edit',
            'admin.notifications.update',
            'admin.notifications.destroy',
            'admin.notifications.templates.store',
            'admin.notifications.templates.update',
            'admin.notifications.templates.destroy' => ['Manage Notifications'],

            'admin.settings.index' => ['View Settings'],
            'admin.settings.update',
            'admin.settings.update-email',
            'admin.settings.update-payment-methods',
            'admin.settings.clear-cache' => ['Edit Settings'],

            'admin.contact-submissions.index',
            'admin.contact-submissions.show' => ['View Contact Submissions'],

            'admin.settings.redirect-links.index' => ['View Redirect Links'],
            'admin.settings.redirect-links.store',
            'admin.settings.redirect-links.update',
            'admin.settings.redirect-links.destroy' => ['Manage Redirect Links'],

            'admin.settings.blacklists.index' => ['View Blacklists'],
            'admin.settings.blacklists.create',
            'admin.settings.blacklists.store',
            'admin.settings.blacklists.edit',
            'admin.settings.blacklists.update',
            'admin.settings.blacklists.bulk-destroy',
            'admin.settings.blacklists.destroy' => ['Manage Blacklists'],

            'admin.car-models.manage',
            'admin.car-models.search',
            'admin.car-models.sample-csv' => ['View Car Models'],
            'admin.car-models.store',
            'admin.car-models.update',
            'admin.car-models.destroy',
            'admin.car-models.import' => ['Manage Car Models'],

            default => $this->locationRoutePermissions($name),
        };
    }

    /**
     * @return list<string>|null
     */
    protected function locationRoutePermissions(string $name): ?array
    {
        if (! str_starts_with($name, 'admin.locations.')) {
            return null;
        }

        $view = [
            'admin.locations.countries.index',
            'admin.locations.countries.create',
            'admin.locations.countries.edit',
            'admin.locations.states.hub',
            'admin.locations.states.index',
            'admin.locations.states.create',
            'admin.locations.states.edit',
            'admin.locations.cities.hub',
            'admin.locations.cities.index',
            'admin.locations.cities.create',
            'admin.locations.cities.edit',
            'admin.locations.city-areas.manage',
            'admin.locations.city-areas.search',
            'admin.locations.city-areas.sample-csv',
            'admin.locations.city-areas.index',
            'admin.locations.city-areas.create',
            'admin.locations.city-areas.edit',
        ];

        $manage = [
            'admin.locations.countries.store',
            'admin.locations.countries.update',
            'admin.locations.countries.toggle-top',
            'admin.locations.countries.destroy',
            'admin.locations.states.store',
            'admin.locations.states.update',
            'admin.locations.states.toggle-top',
            'admin.locations.states.destroy',
            'admin.locations.cities.store',
            'admin.locations.cities.import',
            'admin.locations.cities.update',
            'admin.locations.cities.toggle-top',
            'admin.locations.cities.toggle-popular',
            'admin.locations.cities.destroy',
            'admin.locations.city-areas.import',
            'admin.locations.city-areas.store',
            'admin.locations.city-areas.store-single',
            'admin.locations.city-areas.update',
            'admin.locations.city-areas.update-manage',
            'admin.locations.city-areas.toggle-popular',
            'admin.locations.city-areas.destroy',
            'admin.locations.city-areas.destroy-manage',
        ];

        if (in_array($name, $view, true)) {
            return ['View Locations'];
        }

        if (in_array($name, $manage, true)) {
            return ['Manage Locations'];
        }

        return null;
    }
}
