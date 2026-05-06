<?php

namespace App\Observers;

use App\Models\BlogCategory;
use App\Services\QueryCacheService;

class BlogCategoryObserver
{
    private const BUCKETS = ['blog.list'];

    public function saved(BlogCategory $category): void
    {
        if ($category->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($category->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(BlogCategory $category): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(QueryCacheService::class)->bumpVersions(self::BUCKETS);
    }
}
