<?php

namespace App\Console\Commands;

use App\Services\CacheService;
use Illuminate\Console\Command;

class RebuildPublicWebCache extends Command
{
    protected $signature = 'web:rebuild-public-cache';

    protected $description = 'Clear and rebuild public web caches (categories + locations)';

    public function rebuildPublicWebCache(): void
    {
        $cacheService = app(CacheService::class);

        // Invalidate current cache entries/versioned keys.
        $cacheService->forgetCategoryCaches();
        $cacheService->forgetLocationCaches();

        // Warm commonly requested payloads immediately.
        $cacheService->getTree();
        $cacheService->getHeaderCategories();
        $cacheService->getListingSidebarCategories();
        $cacheService->getWebLocations();
        $cacheService->getLocationsSectionPayload();
        $cacheService->getLocationsTreePayload();
        $cacheService->getCategoryPopularLocations();
    }

    public function handle(): int
    {
        $this->rebuildPublicWebCache();

        $this->info('Public web caches rebuilt successfully.');

        return self::SUCCESS;
    }
}
