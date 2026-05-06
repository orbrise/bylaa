<?php

namespace App\Services;

use Closure;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Generic versioned cache for the public web. Each domain (categories, locations,
 * ads, settings, blog, packages, home) has its own version counter; bumping the
 * counter invalidates every key in that domain instantly without scanning Redis.
 *
 * A global "master" version on top of every key allows whole-cache busts on deploy
 * (artisan command below) without flushing other apps that may share the Redis db.
 *
 * remember() wraps Cache::remember in a Cache::lock to prevent thundering-herd
 * rebuilds when a hot key expires. The first request rebuilds; siblings serve the
 * stale value (or the freshly built one once the lock releases).
 */
class VersionedCache
{
    public const DOMAIN_CATEGORIES = 'categories';

    public const DOMAIN_LOCATIONS = 'locations';

    public const DOMAIN_ADS = 'ads';

    public const DOMAIN_SETTINGS = 'settings';

    public const DOMAIN_BLOG = 'blog';

    public const DOMAIN_PACKAGES = 'packages';

    public const DOMAIN_HOME = 'home';

    public const DOMAIN_CONTENT = 'content';

    private const MASTER_VERSION_KEY = 'vcache.master.version';

    private const DOMAIN_VERSION_KEY = 'vcache.domain.%s.version';

    /** Default lock window for stampede protection (seconds). */
    private const LOCK_TTL_SECONDS = 10;

    /** @var array<string, int> request-scoped memo of domain versions */
    private array $versionMemo = [];

    private ?int $masterVersionMemo = null;

    public function masterVersion(): int
    {
        return $this->masterVersionMemo ??= (int) Cache::get(self::MASTER_VERSION_KEY, 1);
    }

    public function domainVersion(string $domain): int
    {
        return $this->versionMemo[$domain] ??= (int) Cache::get(
            sprintf(self::DOMAIN_VERSION_KEY, $domain),
            1
        );
    }

    /**
     * Build a fully-versioned cache key. Format:
     *   vcache.m{master}.d{domain}{domainV}.{key}
     */
    public function buildKey(string $domain, string $key): string
    {
        return sprintf(
            'vcache.m%d.d%s%d.%s',
            $this->masterVersion(),
            $domain,
            $this->domainVersion($domain),
            $key
        );
    }

    /**
     * Cache::remember + stampede protection via Cache::lock when supported.
     * The lock has a short TTL so a crashed builder can't block other requests forever.
     *
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public function remember(string $domain, string $key, int $ttlSeconds, Closure $callback): mixed
    {
        $fullKey = $this->buildKey($domain, $key);
        $ttl = max(1, $ttlSeconds);

        $hit = Cache::get($fullKey);
        if ($hit !== null) {
            return $hit;
        }

        $store = Cache::getStore();
        if (! $store instanceof LockProvider) {
            return Cache::remember($fullKey, $ttl, $callback);
        }

        $lock = Cache::lock($fullKey.':lock', self::LOCK_TTL_SECONDS);

        if ($lock->get()) {
            try {
                return Cache::remember($fullKey, $ttl, $callback);
            } finally {
                optional($lock)->release();
            }
        }

        // Another worker is rebuilding. Wait briefly, then read whatever lands.
        try {
            $lock->block(self::LOCK_TTL_SECONDS);
            $value = Cache::get($fullKey);

            return $value ?? $callback();
        } catch (\Throwable $e) {
            Log::warning('VersionedCache: lock wait timeout', [
                'key' => $fullKey,
                'error' => $e->getMessage(),
            ]);

            return $callback();
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Invalidate a single domain. Constant-time — just bumps a counter.
     */
    public function bump(string $domain): void
    {
        $current = (int) Cache::get(sprintf(self::DOMAIN_VERSION_KEY, $domain), 1);
        Cache::forever(sprintf(self::DOMAIN_VERSION_KEY, $domain), $current + 1);
        unset($this->versionMemo[$domain]);
    }

    /**
     * Invalidate every cached value across all domains. Use on deploy.
     */
    public function bumpAll(): void
    {
        $current = (int) Cache::get(self::MASTER_VERSION_KEY, 1);
        Cache::forever(self::MASTER_VERSION_KEY, $current + 1);
        $this->masterVersionMemo = null;
        $this->versionMemo = [];
    }

    /**
     * Forget a specific key (rare — prefer bump). Useful for ad-detail-style caches
     * where a single record changed and we don't want to invalidate the whole domain.
     */
    public function forget(string $domain, string $key): void
    {
        Cache::forget($this->buildKey($domain, $key));
    }
}
