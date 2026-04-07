<?php

namespace App\Observers;

use App\Models\Setting;
use App\Services\CacheService;

/**
 * Default country and other settings affect cached location payloads.
 */
class SettingLocationCacheObserver
{
    public function saved(Setting $setting): void
    {
        if ($setting->key === 'country_id') {
            app(CacheService::class)->forgetLocationCaches();
        }
    }

    public function deleted(Setting $setting): void
    {
        if ($setting->key === 'country_id') {
            app(CacheService::class)->forgetLocationCaches();
        }
    }
}
