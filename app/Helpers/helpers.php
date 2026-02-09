<?php

if (!function_exists('visitor_location')) {
    /**
     * Get visitor IP/location from session (set by SetVisitorLocation middleware or client POST).
     * Available everywhere on backend for non-admin visitors.
     *
     * @param string|null $key  Optional: 'ip', 'country', 'country_code', 'region', 'city', 'lat', 'lng', 'timezone'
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

if (!function_exists('setting')) {
    /**
     * Get a setting value by key.
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting(string $key, $default = null)
    {
        return \App\Helpers\SettingsHelper::get($key, $default);
    }
}

if (!function_exists('default_currency')) {
    /**
     * Get the default currency.
     * 
     * @return string
     */
    function default_currency(): string
    {
        return \App\Helpers\SettingsHelper::getDefaultCurrency();
    }
}

