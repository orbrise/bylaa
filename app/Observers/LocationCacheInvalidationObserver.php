<?php

namespace App\Observers;

use App\Models\Country;
use App\Services\CacheService;
use App\Support\WebCountry;

/**
 * Bumps public location cache version when hierarchy rows change.
 */
class LocationCacheInvalidationObserver
{
    public function saved(object $model): void
    {
        if ($model instanceof Country) {
            WebCountry::flushRoutePatternCache();
        }

        if (! method_exists($model, 'wasRecentlyCreated')) {
            return;
        }

        if ($model->wasRecentlyCreated) {
            app(CacheService::class)->forgetLocationCaches();

            return;
        }

        $meaningful = collect(array_keys($model->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            app(CacheService::class)->forgetLocationCaches();
        }
    }

    public function deleted(object $model): void
    {
        if ($model instanceof Country) {
            WebCountry::flushRoutePatternCache();
        }

        app(CacheService::class)->forgetLocationCaches();
    }
}
