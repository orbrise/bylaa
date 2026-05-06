<?php

namespace App\Observers;

use App\Services\VersionedCache;

/**
 * Bump 'blog' domain when posts/categories/menu items change.
 */
class BlogCacheObserver
{
    public function saved(object $model): void
    {
        if (method_exists($model, 'wasRecentlyCreated') && ! $model->wasRecentlyCreated) {
            $changes = method_exists($model, 'getChanges') ? array_keys($model->getChanges()) : [];
            if (collect($changes)->diff(['updated_at'])->isEmpty()) {
                return;
            }
        }

        app(VersionedCache::class)->bump(VersionedCache::DOMAIN_BLOG);
    }

    public function deleted(object $model): void
    {
        app(VersionedCache::class)->bump(VersionedCache::DOMAIN_BLOG);
    }
}
