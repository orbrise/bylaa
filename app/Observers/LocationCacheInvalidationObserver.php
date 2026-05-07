<?php

namespace App\Observers;

use App\Models\Country;
use App\Services\CacheService;
use App\Services\QueryCacheService;
use App\Support\WebCountry;

/**
 * Bumps public location cache version when hierarchy rows change.
 */
class LocationCacheInvalidationObserver
{
    private const QUERY_CACHE_BUCKETS = [
        'ads.listing',
        'ads.search',
        'ads.home_featured',
        'ads.home_recent',
        'content.resolved',
    ];

    public function saved(object $model): void
    {
        if ($model instanceof Country) {
            WebCountry::flushRoutePatternCache();
        }

        if (! method_exists($model, 'wasRecentlyCreated')) {
            return;
        }

        if ($model->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($model->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(object $model): void
    {
        if ($model instanceof Country) {
            WebCountry::flushRoutePatternCache();
        }

        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(CacheService::class)->forgetLocationCaches();
        app(QueryCacheService::class)->bumpVersions(self::QUERY_CACHE_BUCKETS);
    }
}
