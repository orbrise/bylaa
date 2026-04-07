<?php

namespace App\Observers;

use App\Services\CacheService;

/**
 * Bumps public location cache version when hierarchy rows change.
 */
class LocationCacheInvalidationObserver
{
    public function saved(object $model): void
    {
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
        app(CacheService::class)->forgetLocationCaches();
    }
}
