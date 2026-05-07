<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache store that will be used by the
    | framework. This connection is utilized if another isn't explicitly
    | specified when running a cache operation inside the application.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    |
    | Here you may define all of the cache "stores" for your application as
    | well as their drivers. You may even define multiple stores for the
    | same cache driver to group types of items stored in your caches.
    |
    | Supported drivers: "array", "database", "file", "memcached",
    |                    "redis", "dynamodb", "octane",
    |                    "failover", "null"
    |
    */

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    |
    | When utilizing the APC, database, memcached, Redis, and DynamoDB cache
    | stores, there might be other applications using the same cache. For
    | that reason, you may prefix every cache key to avoid collisions.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

    /*
    |--------------------------------------------------------------------------
    | Public web cache TTL (CacheService: categories + locations)
    |--------------------------------------------------------------------------
    |
    | Single TTL in seconds for all public category and location cache entries
    | (tree, header, listing sidebar, parent category page fragments, location APIs).
    | Default: 86400 (24 hours) when PUBLIC_WEB_CACHE_TTL is not set.
    |
    */

    'public_web_ttl_seconds' => max(1, (int) env('PUBLIC_WEB_CACHE_TTL', 86400)),

    /*
    |--------------------------------------------------------------------------
    | Query cache (App\Services\QueryCacheService)
    |--------------------------------------------------------------------------
    |
    | Per-bucket TTL (seconds) for the query-result cache. Each bucket maps to
    | a versioned key, so changing TTL only affects new entries while
    | invalidation keeps using version bumps from model observers.
    |
    | Set the matching env var to override per environment, or set
    | QUERY_CACHE_ENABLED=false to bypass the layer entirely.
    |
    */

    'query_cache' => [
        'enabled' => filter_var(env('QUERY_CACHE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),

        'ttl' => [
            'ads.home_featured' => (int) env('QCACHE_TTL_HOME_FEATURED', 600),
            'ads.home_recent' => (int) env('QCACHE_TTL_HOME_RECENT', 300),
            'ads.listing' => (int) env('QCACHE_TTL_ADS_LISTING', 300),
            'ads.filters' => (int) env('QCACHE_TTL_ADS_FILTERS', 3600),
            'ads.details' => (int) env('QCACHE_TTL_ADS_DETAILS', 600),
            'ads.similar' => (int) env('QCACHE_TTL_ADS_SIMILAR', 600),
            'ads.search' => (int) env('QCACHE_TTL_ADS_SEARCH', 60),
            'pkg.list' => (int) env('QCACHE_TTL_PKG_LIST', 3600),
            'content.home' => (int) env('QCACHE_TTL_CONTENT_HOME', 1800),
            'content.resolved' => (int) env('QCACHE_TTL_CONTENT_RESOLVED', 1800),
            'category.resolve' => (int) env('QCACHE_TTL_CATEGORY_RESOLVE', 21600),
            'ads.spotlight_package' => (int) env('QCACHE_TTL_SPOTLIGHT_PKG', 3600),
            'blog.list' => (int) env('QCACHE_TTL_BLOG_LIST', 900),
            'blog.show' => (int) env('QCACHE_TTL_BLOG_SHOW', 1800),
            'page.show' => (int) env('QCACHE_TTL_PAGE_SHOW', 3600),
            'seller.public' => (int) env('QCACHE_TTL_SELLER_PUBLIC', 600),
        ],

        // Default TTL when a bucket is not explicitly configured above.
        'default_ttl' => (int) env('QCACHE_TTL_DEFAULT', 300),
    ],

];
