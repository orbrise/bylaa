<?php

if (! function_exists('web_route')) {
    /**
     * Generate a URL for a web route, using the country-prefixed route name when the
     * request is under /{country_slug}/...
     *
     * @param  array<string, mixed>|\Illuminate\Http\Request|null  $parameters
     */
    function web_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $request = request();

        $slug = $request?->route('country_slug');
        if (is_string($slug) && $slug !== '') {
            $params = is_array($parameters) ? $parameters : [];

            return route('country.'.$name, array_merge(['country_slug' => $slug], $params), $absolute);
        }

        if ($request?->attributes->get('web_market') === 'country') {
            $slug = $request->attributes->get('web_country_slug');
            if (is_string($slug) && $slug !== '') {
                $params = is_array($parameters) ? $parameters : [];

                return route('country.'.$name, array_merge(['country_slug' => $slug], $params), $absolute);
            }
        }

        return route($name, $parameters, $absolute);
    }
}

if (! function_exists('visitor_location')) {
    /**
     * Get visitor IP/location from session (set by SetVisitorLocation middleware or client POST).
     * Available everywhere on backend for non-admin visitors.
     *
     * @param  string|null  $key  Optional: 'ip', 'country', 'country_code', 'region', 'city', 'lat', 'lng', 'timezone'
     * @return array{ip: string, country: string|null, country_code: string|null, region: string|null, city: string|null, lat: float|null, lng: float|null, timezone: string|null}|string|float|null
     */
    function visitor_location(?string $key = null)
    {
        $data = request()->session()->get('visitor_geo');
        if ($data === null) {
            return $key === null ? [] : null;
        }
        if ($key !== null) {
            return $data[$key] ?? null;
        }

        return $data;
    }
}

if (! function_exists('setting')) {
    /**
     * Get a setting value by key.
     *
     * @param  mixed  $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return \App\Helpers\SettingsHelper::get($key, $default);
    }
}

if (! function_exists('default_currency')) {
    /**
     * Get the default currency.
     */
    function default_currency(): string
    {
        return \App\Helpers\SettingsHelper::getDefaultCurrency();
    }
}

if (! function_exists('convert_to_default_currency')) {
    /**
     * Convert an amount from a given currency to the default currency (from settings).
     *
     * @return float|null Returns converted amount, or null if conversion not available
     */
    function convert_to_default_currency(float $amount, string $fromCurrency): ?float
    {
        $defaultCurrency = default_currency();
        if ($fromCurrency === $defaultCurrency) {
            return $amount;
        }
        $rates = config('currencies.exchange_rates_to_pkr', []);
        $rateFrom = $rates[$fromCurrency] ?? null;
        $rateDefault = $rates[$defaultCurrency] ?? 1;
        if ($rateFrom === null || $rateFrom <= 0) {
            return null;
        }
        $amountInPkr = $amount * $rateFrom;

        return round($amountInPkr / $rateDefault, 2);
    }
}

if (! function_exists('current_page_slug')) {
    /**
     * Get the pages table slug for the current request (excluding app URL; uses route/path).
     * Use this to load Page title/meta from the pages table for static website pages.
     *
     * @param  \Illuminate\Http\Request|null  $request  Defaults to current request
     * @return string|null Page slug (e.g. 'post-ad', 'my-account', 'login') or null if not a page route
     */
    function current_page_slug(?\Illuminate\Http\Request $request = null): ?string
    {
        $request = $request ?? request();
        $routeName = $request->route()?->getName();

        if (is_string($routeName) && str_starts_with($routeName, 'country.')) {
            $routeName = substr($routeName, strlen('country.'));
        }

        if ($routeName !== null) {
            $slugByRoute = [
                'home' => null,
                'post' => 'post-ad',
                'my-account' => 'my-account',
                'my-account.my-ads' => 'my-ads',
                'my-account.upgrade' => 'upgrade-account',
                'my-account.notifications' => 'notifications',
                'my-account.messages' => 'messages',
                'my-account.wallet' => 'wallet',
                'my-account.reviews' => 'reviews',
                'my-account.settings' => 'settings',
                'my-account.favorites' => null,
                'my-account.wishlist' => null,
                'my-account.following' => 'following',
                'cart' => 'cart',
                'checkout' => 'checkout',
                'search.ads' => 'search',
                'sitemap' => 'sitemap',
                'page.show' => null,
                'privacy' => 'privacy-policy',
                'terms' => 'terms-and-conditions',
                'contact' => 'contact-us',
                'anti-scam' => 'anti-scam',
            ];

            if (isset($slugByRoute[$routeName])) {
                return $slugByRoute[$routeName];
            }

            if ($routeName === 'page.show') {
                return $request->route('slug');
            }
        }

        $path = $request->path();
        if ($request->attributes->get('web_market') === 'country') {
            $parts = array_values(array_filter(explode('/', trim($path, '/'))));
            array_shift($parts);
            $path = implode('/', $parts);
        }

        if ($path === '' || $path === '/') {
            return null;
        }

        $segments = array_filter(explode('/', $path));
        if ($segments === []) {
            return null;
        }

        $pathToSlug = [
            'post' => 'post-ad',
            'my-account' => 'my-account',
            'my-ads' => 'my-ads',
            'upgrade' => 'upgrade-account',
            'notifications' => 'notifications',
            'messages' => 'messages',
            'wallet' => 'wallet',
            'reviews' => 'reviews',
            'settings' => 'settings',
            'following' => 'following',
            'cart' => 'cart',
            'checkout' => 'checkout',
            'search' => 'search',
            'sitemap' => 'sitemap',
            'login' => 'login',
            'register' => 'register',
            'privacy-policy' => 'privacy-policy',
            'terms' => 'terms-and-conditions',
            'contact-us' => 'contact-us',
            'anti-scam' => 'anti-scam',
            'packages' => 'pricing',
        ];

        $last = end($segments);
        if (isset($pathToSlug[$last])) {
            return $pathToSlug[$last];
        }

        $first = reset($segments);
        if (isset($pathToSlug[$first])) {
            return $pathToSlug[$first];
        }

        return null;
    }
}

if (! function_exists('page_slug_from_path')) {
    /**
     * Get the pages table slug from a URL path (without app base URL).
     * e.g. "/my-account/upgrade" -> "upgrade-account", "/login" -> "login".
     *
     * @param  string  $path  Path segment only (e.g. "my-account/upgrade" or "login")
     */
    function page_slug_from_path(string $path): ?string
    {
        $path = trim($path, '/');
        if ($path === '') {
            return null;
        }

        $segments = array_filter(explode('/', $path));
        if ($segments === []) {
            return null;
        }

        $pathToSlug = [
            'post' => 'post-ad',
            'my-account' => 'my-account',
            'my-ads' => 'my-ads',
            'upgrade' => 'upgrade-account',
            'notifications' => 'notifications',
            'messages' => 'messages',
            'wallet' => 'wallet',
            'reviews' => 'reviews',
            'settings' => 'settings',
            'following' => 'following',
            'cart' => 'cart',
            'checkout' => 'checkout',
            'search' => 'search',
            'sitemap' => 'sitemap',
            'login' => 'login',
            'register' => 'register',
            'privacy-policy' => 'privacy-policy',
            'terms' => 'terms-and-conditions',
            'contact-us' => 'contact-us',
            'anti-scam' => 'anti-scam',
            'packages' => 'pricing',
        ];

        $last = end($segments);
        if (isset($pathToSlug[$last])) {
            return $pathToSlug[$last];
        }

        $first = reset($segments);
        if (isset($pathToSlug[$first])) {
            return $pathToSlug[$first];
        }

        return null;
    }
}
