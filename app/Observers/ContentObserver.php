<?php

namespace App\Observers;

use App\Models\Content;
use App\Services\QueryCacheService;

class ContentObserver
{
    private const BUCKETS = ['content.resolved', 'content.home'];

    public function saved(Content $content): void
    {
        if ($content->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($content->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(Content $content): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(QueryCacheService::class)->bumpVersions(self::BUCKETS);
    }
}
