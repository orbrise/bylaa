<?php

namespace App\Services;

use App\Helpers\MediaSettingsHelper;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\TagList;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBlogService
{
    public function __construct(
        protected ImageUploadService $imageUploadService
    ) {}

    public function paginateForAdmin(Request $request): LengthAwarePaginator
    {
        return BlogPost::query()
            ->with(['category:id,name', 'tags:id,name'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = $request->search;
                $query->where(function ($q) use ($term) {
                    $q->where('title', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                if ($request->status === 'published') {
                    $query->where('is_published', true);
                } elseif ($request->status === 'draft') {
                    $query->where('is_published', false);
                }
            })
            ->latest('id')
            ->paginate(max(5, min(100, $request->integer('per_page', 10))))
            ->withQueryString();
    }

    /**
     * @return Collection<int, BlogCategory>
     */
    public function activeCategoriesForAdmin(): Collection
    {
        return BlogCategory::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return Collection<int, TagList>
     */
    public function tagOptionsForAdmin(): Collection
    {
        return TagList::query()
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @param  array<string, mixed>  $attributes  Validated scalar fields (no file keys)
     */
    public function createBlog(array $attributes, ?UploadedFile $featuredImage, array $tagNames = []): BlogPost
    {
        return DB::transaction(function () use ($attributes, $featuredImage, $tagNames) {
            $post = BlogPost::create($attributes);
            $this->syncTags($post, $tagNames);

            if ($featuredImage) {
                $path = $this->storeFeaturedImage($post, $featuredImage);
                $post->update(['featured_image' => $path]);
            }

            return $post->fresh();
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function updateBlog(BlogPost $post, array $attributes, ?UploadedFile $featuredImage, array $tagNames = []): BlogPost
    {
        return DB::transaction(function () use ($post, $attributes, $featuredImage, $tagNames) {
            $post->update($attributes);
            $this->syncTags($post, $tagNames);

            if ($featuredImage) {
                $this->deleteStoredFeaturedImage($post);
                $path = $this->storeFeaturedImage($post, $featuredImage);
                $post->update(['featured_image' => $path]);
            }

            return $post->fresh();
        });
    }

    public function deleteBlog(BlogPost $post): void
    {
        $this->deleteStoredFeaturedImage($post);
        $post->delete();
    }

    /**
     * @param  array<string, mixed>  $validated  From FormRequest::validated()
     * @return array<string, mixed>
     */
    public function attributesFromValidated(array $validated, ?int $exceptPostId = null): array
    {
        $slug = isset($validated['slug']) && is_string($validated['slug']) && trim($validated['slug']) !== ''
            ? trim($validated['slug'])
            : Str::slug($validated['title']);

        $slug = $this->uniqueSlug($slug, $exceptPostId);

        $publishedAt = $validated['published_at'] ?? null;
        if ($publishedAt === '') {
            $publishedAt = null;
        }

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'blog_category_id' => $validated['blog_category_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'author_name' => isset($validated['author_name']) && is_string($validated['author_name']) && trim($validated['author_name']) !== ''
                ? trim($validated['author_name'])
                : null,
            'body' => $validated['body'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_published' => (bool) ($validated['is_published'] ?? false),
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
            'published_at' => $publishedAt,
        ];
    }

    protected function uniqueSlug(string $slug, ?int $exceptPostId): string
    {
        $base = $slug;
        $candidate = $slug;
        $n = 0;

        while (BlogPost::query()
            ->where('slug', $candidate)
            ->when($exceptPostId, fn ($q) => $q->where('id', '!=', $exceptPostId))
            ->exists()) {
            $n++;
            $candidate = $base.'-'.$n;
        }

        return $candidate;
    }

    protected function storeFeaturedImage(BlogPost $post, UploadedFile $file): string
    {
        $targetBytes = MediaSettingsHelper::getTargetMaxBytes('general');
        $filename = 'featured_'.Str::uuid()->toString().'.webp';

        return $this->imageUploadService->upload(
            $file,
            'blog-posts/'.$post->id,
            'public',
            $filename,
            true,
            $targetBytes,
            MediaSettingsHelper::getMaxWidth('general'),
            MediaSettingsHelper::getMaxHeight('general'),
            'webp'
        );
    }

    protected function deleteStoredFeaturedImage(BlogPost $post): void
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
    }

    /**
     * @param  array<int, string>  $tagNames
     */
    protected function syncTags(BlogPost $post, array $tagNames): void
    {
        $normalizedNames = $this->normalizeTagNames($tagNames);

        if ($normalizedNames === []) {
            $post->tags()->sync([]);

            return;
        }

        $tagIds = collect($normalizedNames)->map(function (string $name): int {
            $tag = TagList::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );

            return $tag->id;
        })->values()->all();

        $post->tags()->sync($tagIds);
    }

    /**
     * @param  array<int, string>  $tagNames
     * @return array<int, string>
     */
    public function normalizeTagNames(array $tagNames): array
    {
        return collect($tagNames)
            ->filter(fn ($name) => is_string($name))
            ->map(fn (string $name) => trim($name))
            ->filter(fn (string $name) => $name !== '')
            ->map(fn (string $name) => Str::of($name)->squish()->toString())
            ->map(fn (string $name) => Str::limit($name, 50, ''))
            ->map(fn (string $name) => Str::title(Str::lower($name)))
            ->unique()
            ->values()
            ->all();
    }
}
