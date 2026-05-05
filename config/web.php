<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default (root) marketing site
    |--------------------------------------------------------------------------
    |
    | When true, the main web app is registered at APP_URL paths (no country
    | prefix). When false, unscoped web URLs redirect to the default country
    | prefix (see default_country_slug).
    |
    */
    'default_site_enabled' => filter_var(
        env('WEB_DEFAULT_SITE_ENABLED', true),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
    |--------------------------------------------------------------------------
    | Default country URL segment (Pakistan rollout)
    |--------------------------------------------------------------------------
    |
    | Used when default_site_enabled is false (redirect target) and as the
    | fallback slug for country-prefixed routes.
    |
    */
    'default_country_slug' => env('WEB_DEFAULT_COUNTRY_SLUG', 'pk'),

];
