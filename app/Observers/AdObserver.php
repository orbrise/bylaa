<?php

namespace App\Observers;

use App\Models\Ad;
use App\Services\CacheService;
use App\Services\VersionedCache;

class AdObserver
{
    /**
     * Parent category pages cache subcategory ads_count; refresh when an ad changes meaningfully.
     * Skip pure view-counter updates so we do not bump version on every page view.
     */
    public function saved(Ad $ad): void
    {
        if ($ad->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $changed = collect(array_keys($ad->getChanges()));
        $noiseOnly = $changed->diff(['views', 'updated_at'])->isEmpty();

        if ($noiseOnly) {
            return;
        }

        $this->invalidate();
    }

    public function deleted(Ad $ad): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(CacheService::class)->bumpParentCategoryPagesVersion();
        $cache = app(VersionedCache::class);
        $cache->bump(VersionedCache::DOMAIN_ADS);
        $cache->bump(VersionedCache::DOMAIN_HOME);
    }
}
