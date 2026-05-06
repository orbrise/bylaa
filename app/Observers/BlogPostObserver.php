<?php

namespace App\Observers;

use App\Models\BlogPost;
use App\Services\QueryCacheService;

class BlogPostObserver
{
    private const BUCKETS = ['blog.list', 'blog.show'];

    public function saved(BlogPost $post): void
    {
        if ($post->wasRecentlyCreated) {
            $this->invalidate();

            return;
        }

        $meaningful = collect(array_keys($post->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningful) {
            $this->invalidate();
        }
    }

    public function deleted(BlogPost $post): void
    {
        $this->invalidate();
    }

    private function invalidate(): void
    {
        app(QueryCacheService::class)->bumpVersions(self::BUCKETS);
    }
}
