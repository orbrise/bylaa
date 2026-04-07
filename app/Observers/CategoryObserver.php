<?php

namespace App\Observers;

use App\Models\Category;

class CategoryObserver
{
    public function saved(Category $category): void
    {
        if ($category->wasRecentlyCreated) {
            Category::forgetPublicListCaches();

            return;
        }

        $meaningfulChange = collect(array_keys($category->getChanges()))
            ->diff(['updated_at'])
            ->isNotEmpty();

        if ($meaningfulChange) {
            Category::forgetPublicListCaches();
        }
    }

    public function deleted(Category $category): void
    {
        Category::forgetPublicListCaches();
    }
}
