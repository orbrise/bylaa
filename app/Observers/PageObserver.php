<?php

namespace App\Observers;

use App\Models\Page;
use App\Services\QueryCacheService;

class PageObserver
{
    private const BUCKETS = ['page.show'];

    public function saved(Page $page): void
    {
        if ($page->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($page->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(Page $page): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(QueryCacheService::class)->bumpVersions(self::BUCKETS);
    }
}
