<?php

namespace App\Services;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Versioned query-result cache.
 *
 * Cache keys live in named buckets (e.g. "ads.listing", "blog.list"). Each
 * bucket has its own integer version counter; bumping that version invalidates
 * every key in the bucket without scanning the cache store.
 *
 * Keys are derived from a deterministic SHA1 of:
 *   bucket + ksort(params) + scope + bucketVersion
 *
 * Param normalisation is a per-bucket whitelist: anything not in the whitelist
 * is dropped before hashing so attackers can't blow up the keyspace by adding
 * arbitrary `?foo=bar` query strings.
 *
 * Public scopes:
 *  - null/"" = fully public (no per-user, no per-visitor)
 *  - "vc:{city}" = visitor-city scoped (used when AdService applies city-boost
 *    filtering based on visitor_geo)
 *
 * Auth-only fields like is_wishlisted / is_following must NOT be inside the
 * cached payload; controllers should overlay them after cache-hit.
 */
class QueryCacheService
{
    /**
     * Param whitelists per bucket. `'*'` permits arbitrary keys (escape hatch).
     *
     * @var array<string, array<int, string>|string>
     */
    private const WHITELISTS = [
        'ads.home_featured' => ['country', 'limit'],
        'ads.home_recent' => ['country', 'limit'],
        'ads.listing' => [
            'mode', 'raw_slug', 'slug', 'category_slug', 'location_slug', 'page', 'per_page',
            'price_min', 'price_max', 'with_picture', 'sort',
            'year_from', 'year_to', 'mileage_min', 'mileage_max',
            'attributes', 'filters',
        ],
        'ads.filters' => ['category', 'location'],
        'ads.details' => ['slug'],
        'ads.spotlight_package' => [],
        'category.resolve' => ['slug'],
        'ads.similar' => ['ad_id', 'category_id'],
        'ads.search' => ['q', 'lat', 'lng', 'city', 'limit'],
        'blog.list' => ['category', 'search', 'page'],
        'blog.show' => ['slug'],
        'page.show' => ['slug'],
        'pkg.list' => ['type'],
        'content.home' => '*',
        'content.resolved' => ['category_id', 'subcategory_id', 'city_id', 'state_id', 'country_id'],
        'seller.public' => ['id'],
    ];

    /**
     * Hard cap on a single signature input string. If exceeded we bypass
     * the cache rather than store a key with degenerate cardinality.
     */
    private const MAX_SIGNATURE_INPUT_LENGTH = 4096;

    /**
     * Wrap a query: hit the cache or execute and store.
     *
     * @template T
     *
     * @param  array<string, mixed>  $params
     * @param  Closure(): T  $miss
     * @return T
     */
    public function remember(string $bucket, array $params, ?string $scope, Closure $miss): mixed
    {
        if (! $this->enabled()) {
            return $miss();
        }

        $key = $this->signature($bucket, $params, $scope);

        if ($key === null) {
            // Param signature too large -> bypass cache.
            return $miss();
        }

        $ttl = $this->ttlFor($bucket);

        return Cache::remember($key, $ttl, $miss);
    }

    /**
     * Bump a bucket's version, invalidating every key inside it.
     */
    public function bumpVersion(string $bucket): void
    {
        $key = $this->versionKey($bucket);
        $current = (int) Cache::get($key, 1);
        Cache::forever($key, $current + 1);
    }

    /**
     * Bump several buckets in one call (useful from observers).
     *
     * @param  array<int, string>  $buckets
     */
    public function bumpVersions(array $buckets): void
    {
        foreach (array_unique($buckets) as $bucket) {
            $this->bumpVersion($bucket);
        }
    }

    /**
     * Build a deterministic, namespaced cache key for the (bucket, params, scope) triple.
     * Returns null if the underlying input is too large to safely cache.
     *
     * @param  array<string, mixed>  $params
     */
    public function signature(string $bucket, array $params, ?string $scope = null): ?string
    {
        $version = (int) Cache::get($this->versionKey($bucket), 1);
        $normalised = $this->normaliseParams($bucket, $params);
        $scope = $scope === null || $scope === '' ? '_' : $scope;

        $payload = $bucket.'|v'.$version.'|s:'.$scope.'|p:'.json_encode($normalised, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if (strlen($payload) > self::MAX_SIGNATURE_INPUT_LENGTH) {
            return null;
        }

        return 'qcache:'.$bucket.':'.sha1($payload);
    }

    /**
     * Extract a normalised, whitelist-filtered, deterministically-sorted param array.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    public function normaliseParams(string $bucket, array $params): array
    {
        $whitelist = self::WHITELISTS[$bucket] ?? '*';

        if ($whitelist !== '*') {
            $allowed = is_array($whitelist) ? $whitelist : [];
            $params = array_intersect_key($params, array_flip($allowed));
        }

        $params = array_filter($params, static function ($v) {
            if (is_string($v)) {
                return trim($v) !== '';
            }
            if (is_array($v)) {
                return ! empty($v);
            }

            return $v !== null && $v !== '';
        });

        $params = $this->normaliseValues($params);
        ksort($params);

        return $params;
    }

    /**
     * Should the layer respond at all? Allow a quick global kill switch.
     */
    public function enabled(): bool
    {
        if ((bool) config('cache.query_cache.enabled', true) === false) {
            return false;
        }

        $request = app()->bound('request') ? app('request') : null;
        if ($request instanceof Request) {
            if ($request->headers->get('X-Cache-Bypass') === '1') {
                return false;
            }
            if ($request->boolean('nocache') && $this->canBypassFromRequest($request)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Build a visitor-city scope string compatible with `vc:{city}` convention.
     */
    public function visitorCityScope(?string $city): ?string
    {
        if ($city === null) {
            return null;
        }

        $city = trim(mb_strtolower($city));

        return $city === '' ? null : 'vc:'.$city;
    }

    private function ttlFor(string $bucket): int
    {
        $configured = (int) (config('cache.query_cache.ttl.'.$bucket) ?? 0);
        if ($configured > 0) {
            return $configured;
        }

        $default = (int) config('cache.query_cache.default_ttl', 300);

        return max(1, $default);
    }

    private function versionKey(string $bucket): string
    {
        return 'qcache.v.'.$bucket;
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    private function normaliseValues(array $params): array
    {
        foreach ($params as $key => $value) {
            if (is_array($value)) {
                $params[$key] = $this->normaliseValues($value);
                ksort($params[$key]);
                continue;
            }
            if (is_string($value)) {
                $params[$key] = trim($value);
                continue;
            }
            if (is_bool($value)) {
                $params[$key] = $value ? 1 : 0;
                continue;
            }
        }

        return $params;
    }

    /**
     * Only allow `?nocache=1` for staff (admin-authed users) to avoid abuse.
     */
    private function canBypassFromRequest(Request $request): bool
    {
        try {
            $admin = $request->user('admin');

            return $admin !== null;
        } catch (\Throwable) {
            return false;
        }
    }
}
