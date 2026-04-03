<?php

namespace App\Services;

use App\Models\BlogCategory;
use App\Models\BlogMenuItem;
use App\Models\BlogPost;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class BlogService
{
    public function listForWeb(Request $request): LengthAwarePaginator
    {
        return BlogPost::query()
            ->with(['category:id,name,slug'])
            ->where('is_published', true)
            ->when($request->filled('category'), function ($query) use ($request) {
                $categorySlug = (string) $request->string('category');
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim((string) $request->string('search'));
                if ($term === '') {
                    return;
                }
                $like = '%'.addcslashes($term, '%_\\').'%';
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('body', 'like', $like);
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    public function activeCategories(): Collection
    {
        return BlogCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);
    }

    public function featuredPosts(int $limit = 5): Collection
    {
        return BlogPost::query()
            ->with(['category:id,name,slug'])
            ->where('is_published', true)
            ->where('is_featured', true)
            ->latest('published_at')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    public function findPublishedBySlug(string $slug): BlogPost
    {
        return BlogPost::query()
            ->with([
                'category:id,name,slug',
                'tags:id,name,slug',
            ])
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function relatedPosts(BlogPost $post, int $limit = 8): Collection
    {
        return BlogPost::query()
            ->with(['category:id,name,slug'])
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->when($post->blog_category_id, function ($query) use ($post) {
                $query->where('blog_category_id', $post->blog_category_id);
            })
            ->latest('published_at')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Ordered blog header / strip menu links (from `blog_menu_items`).
     *
     * @return array<int, array{id: int, title: string, link: string}>
     */
    public function menuItemsForWeb(): array
    {
        return BlogMenuItem::query()
            ->orderedForNav()
            ->get(['id', 'title', 'link'])
            ->map(fn (BlogMenuItem $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'link' => $item->link,
            ])
            ->values()
            ->all();
    }
}
