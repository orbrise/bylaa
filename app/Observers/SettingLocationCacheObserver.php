<?php

namespace App\Observers;

use App\Models\Setting;
use App\Services\CacheService;
use App\Services\VersionedCache;

/**
 * Default country and other settings affect cached location payloads.
 * Every setting change also invalidates the 'settings' domain consumed by
 * SettingsHelper so reads pick up the new value immediately.
 */
class SettingLocationCacheObserver
{
    public function saved(Setting $setting): void
    {
        app(VersionedCache::class)->bump(VersionedCache::DOMAIN_SETTINGS);

        if ($setting->key === 'country_id') {
            app(CacheService::class)->forgetLocationCaches();
        }
    }

    public function deleted(Setting $setting): void
    {
        app(VersionedCache::class)->bump(VersionedCache::DOMAIN_SETTINGS);

        if ($setting->key === 'country_id') {
            app(CacheService::class)->forgetLocationCaches();
        }
    }
}
