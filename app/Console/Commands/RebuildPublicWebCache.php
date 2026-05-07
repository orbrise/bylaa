<?php

namespace App\Console\Commands;

use App\Services\CacheService;
use App\Services\QueryCacheService;
use Illuminate\Console\Command;

class RebuildPublicWebCache extends Command
{
    protected $signature = 'web:rebuild-public-cache {--bump-query-cache : Also bump every QueryCacheService bucket version}';

    protected $description = 'Clear and rebuild public web caches (categories + locations) and optionally bump query-cache versions';

    public function rebuildPublicWebCache(bool $bumpQueryCache = false): void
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

        if ($bumpQueryCache) {
            app(QueryCacheService::class)->bumpVersions(self::queryCacheBuckets());
        }
    }

    public function handle(): int
    {
        $this->rebuildPublicWebCache((bool) $this->option('bump-query-cache'));

        $this->info('Public web caches rebuilt successfully.');

        return self::SUCCESS;
    }

    /**
     * @return array<int, string>
     */
    public static function queryCacheBuckets(): array
    {
        return [
            'ads.home_featured',
            'ads.home_recent',
            'ads.listing',
            'ads.filters',
            'ads.details',
            'ads.similar',
            'ads.search',
            'pkg.list',
            'content.home',
            'content.resolved',
            'category.resolve',
            'ads.spotlight_package',
            'blog.list',
            'blog.show',
            'page.show',
            'seller.public',
        ];
    }
}
