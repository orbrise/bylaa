<?php

namespace App\Observers;

use App\Models\Category;
use App\Services\QueryCacheService;

class CategoryObserver
{
    private const QUERY_CACHE_BUCKETS = [
        'ads.listing',
        'ads.filters',
        'category.resolve',
        'content.resolved',
    ];

    public function saved(Category $category): void
    {
        if ($category->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningfulChange = collect(array_keys($category->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningfulChange) {
            $this->invalidate();
        }
    }

    public function deleted(Category $category): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        Category::forgetPublicListCaches();
        app(QueryCacheService::class)->bumpVersions(self::QUERY_CACHE_BUCKETS);
    }
}
