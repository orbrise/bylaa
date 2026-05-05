<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'place_api_key' => env('GOOGLE_PLACE_API_KEY'),
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        // When using country URLs, set GOOGLE_REDIRECT_URI to match the callback path (e.g. /pk/auth/google/callback) and register the same URI in Google Cloud.
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL').'/auth/google/callback'),
    ],

    /*
    |--------------------------------------------------------------------------
    | IP Geolocation (for visitor location / location-based ads)
    |--------------------------------------------------------------------------
    | Used to resolve visitor IP to country/region/city. Result is cached per
    | IP and stored in session so the API is hit only once per visitor session.
    */
    'geolocation' => [
        'api_url' => env('GEOLOCATION_API_URL', 'http://ip-api.com/json/{ip}'),
        'cache_ttl_minutes' => (int) env('GEOLOCATION_CACHE_TTL_MINUTES', 60 * 24), // 24 hours
    ],

];
