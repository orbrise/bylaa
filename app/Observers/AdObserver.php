<?php

namespace App\Observers;

use App\Models\Ad;
use App\Services\CacheService;

class AdObserver
{
    /**
     * Parent category pages cache subcategory ads_count; refresh when an ad changes meaningfully.
     * Skip pure view-counter updates so we do not bump version on every page view.
     */
    public function saved(Ad $ad): void
    {
        if ($ad->wasRecentlyCreated) {
            app(CacheService::class)->bumpParentCategoryPagesVersion();

            return;
        }

        $changed = collect(array_keys($ad->getChanges()));
        $noiseOnly = $changed->diff(['views', 'updated_at'])->isEmpty();

        if ($noiseOnly) {
            return;
        }

        app(CacheService::class)->bumpParentCategoryPagesVersion();
    }

    public function deleted(Ad $ad): void
    {
        app(CacheService::class)->bumpParentCategoryPagesVersion();
    }
}
