<?php

namespace App\Observers;

use App\Models\Package;
use App\Services\QueryCacheService;

class PackageObserver
{
    private const BUCKETS = [
        'pkg.list',
        // Featured ads on the home page depend on which ads currently hold an
        // active package, so package metadata updates should expire that cache.
        'ads.home_featured',
        'ads.listing',
        'ads.spotlight_package',
    ];

    public function saved(Package $package): void
    {
        if ($package->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($package->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(Package $package): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(QueryCacheService::class)->bumpVersions(self::BUCKETS);
    }
}
