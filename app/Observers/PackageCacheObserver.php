<?php

namespace App\Observers;

use App\Services\VersionedCache;

/**
 * Bumps 'packages' (used by home + listing) when packages or their options change.
 * Home page also reflects available packages, so bump 'home' too.
 */
class PackageCacheObserver
{
    public function saved(object $model): void
    {
        if (method_exists($model, 'wasRecentlyCreated') && ! $model->wasRecentlyCreated) {
            $changes = method_exists($model, 'getChanges') ? array_keys($model->getChanges()) : [];
            if (collect($changes)->diff(['updated_at'])->isEmpty()) {
                return;
            }
        }

        $cache = app(VersionedCache::class);
        $cache->bump(VersionedCache::DOMAIN_PACKAGES);
        $cache->bump(VersionedCache::DOMAIN_HOME);
    }

    public function deleted(object $model): void
    {
        $cache = app(VersionedCache::class);
        $cache->bump(VersionedCache::DOMAIN_PACKAGES);
        $cache->bump(VersionedCache::DOMAIN_HOME);
    }
}
