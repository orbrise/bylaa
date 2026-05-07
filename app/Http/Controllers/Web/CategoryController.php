<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\CacheService;
use App\Services\ContentService;
use App\Services\QueryCacheService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function __construct(
        protected ContentService $contentService,
        protected CacheService $cacheService,
        protected QueryCacheService $queryCache,
    ) {}

    /**
     * Cached slug→category-id resolution. Mirrors AdListingController's resolver
     * (same bucket + key) so both controllers share a cache entry.
     */
    private function resolveCategoryIdBySlug(string $slug): ?int
    {
        return $this->queryCache->remember(
            'category.resolve',
            ['slug' => $slug],
            null,
            static function () use ($slug): ?int {
                $row = Category::where('slug', $slug)
                    ->where('is_active', true)
                    ->first(['id']);
                if (! $row) {
                    $row = Category::where('is_active', true)
                        ->where('slug', 'like', '%-'.$slug)
                        ->first(['id']);
                }

                return $row?->id;
            }
        );
    }

    /**
     * Display the subcategory page for a parent category.
     */
    public function index(Request $request, ?string $resolvedSlug = null): Response
    {
        $slug = ($resolvedSlug !== null && $resolvedSlug !== '')
            ? $resolvedSlug
            : (string) $request->route('slug');

        // Light query for routing only; heavy withCount load runs on parent page cache miss only.
        $categoryId = $this->resolveCategoryIdBySlug($slug);
        $category = $categoryId !== null
            ? Category::query()
                ->whereKey($categoryId)
                ->where('is_active', true)
                ->first(['id', 'slug', 'parent_id'])
            : null;

        // Build breadcrumbscontent
        $breadcrumbs = [
            [
                'title' => 'Home',
                'href' => web_route('home'),
            ],
        ];

        if (! $category) {
            // Category not found - still render the page with error message; show default content
            $breadcrumbs[] = [
                'title' => 'Category Not Found',
            ];

            $categoryContent = $this->contentService->getResolvedContent([]);

            return Inertia::render('web/Category', [
                'category' => null,
                'subcategories' => [],
                'breadcrumbs' => $breadcrumbs,
                'notFound' => true,
                'slug' => $slug,
                'categoryContent' => $categoryContent,
                'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
            ]);
        }

        // Subcategory (has parent): show ads listing (AdsList.vue) instead of subcategory page
        if ($category->parent_id !== null) {
            return app(AdListingController::class)->index($request, $slug);
        }

        $pageData = $this->cacheService->rememberParentCategoryPage($slug, function () use ($category) {
            $loaded = Category::query()
                ->whereKey($category->id)
                ->where('is_active', true)
                ->with(['activeChildren' => function ($query) {
                    $query->orderBy('sort_order')
                        ->withCount('ads')
                        ->with(['activeChildren' => function ($subQuery) {
                            $subQuery->orderBy('sort_order')
                                ->withCount('ads');
                        }]);
                }])
                ->first();

            if (! $loaded) {
                throw (new ModelNotFoundException)->setModel(Category::class, [$category->id]);
            }

            $subcategory_style = 'itemslist';

            if ($loaded->slug == 'real-estate') {
                $subcategory_style = 'card';
            } elseif ($loaded->slug == 'for-sale') {
                $subcategory_style = 'card';
            } elseif ($loaded->slug == 'vehicles') {
                $subcategory_style = 'thumb';
            }

            $parentSlug = $loaded->slug;
            $subcategories = $loaded->activeChildren->map(function ($subcategory) use ($parentSlug) {
                $subcategoryDirectSlug = str_starts_with($subcategory->slug, $parentSlug.'-')
                    ? substr($subcategory->slug, strlen($parentSlug) + 1)
                    : $subcategory->slug;
                $nestedSubcategories = $subcategory->activeChildren->map(function ($nestedSubcategory) use ($subcategory) {
                    $nestedDirectSlug = str_starts_with($nestedSubcategory->slug, $subcategory->slug.'-')
                        ? substr($nestedSubcategory->slug, strlen($subcategory->slug) + 1)
                        : $nestedSubcategory->slug;

                    return [
                        'id' => $nestedSubcategory->id,
                        'name' => $nestedSubcategory->name,
                        'slug' => $nestedSubcategory->slug,
                        'slug_for_url' => $nestedDirectSlug,
                        'icon' => $nestedSubcategory->icon,
                        'color' => $nestedSubcategory->color,
                        'description' => $nestedSubcategory->description,
                        'thumb_image' => $this->getImageUrl($nestedSubcategory->thumb_image),
                        'ads_count' => $nestedSubcategory->ads_count ?? 0,
                    ];
                })->toArray();

                return [
                    'id' => $subcategory->id,
                    'name' => $subcategory->name,
                    'slug' => $subcategory->slug,
                    'slug_for_url' => $subcategoryDirectSlug,
                    'icon' => $subcategory->icon,
                    'color' => $subcategory->color,
                    'description' => $subcategory->description,
                    'thumb_image' => $this->getImageUrl($subcategory->thumb_image),
                    'ads_count' => $subcategory->ads_count ?? 0,
                    'children' => $nestedSubcategories,
                ];
            })->values()->all();

            return [
                'subcategory_style' => $subcategory_style,
                'subcategories' => $subcategories,
                'category' => [
                    'id' => $loaded->id,
                    'name' => $loaded->name,
                    'slug' => $loaded->slug,
                    'description' => $loaded->description,
                    'color' => $loaded->color,
                    'thumb_image' => $this->getImageUrl($loaded->thumb_image),
                ],
            ];
        });

        $popularLocations = $this->cacheService->getCategoryPopularLocations();

        $categoryContent = $this->contentService->getResolvedContent([
            'category_id' => $pageData['category']['id'],
            'subcategory_id' => null,
        ]);

        return Inertia::render('web/Category', [
            'category' => $pageData['category'],
            'subcategories' => $pageData['subcategories'],
            'subcategory_style' => $pageData['subcategory_style'],
            'popularLocations' => $popularLocations,
            'categoryContent' => $categoryContent,
            'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
        ]);
    }

    /**
     * Get image URL if file exists, otherwise return null.
     */
    private function getImageUrl(?string $imagePath): ?string
    {
        if (empty($imagePath)) {
            return null;
        }

        // Check if file exists in storage
        if (Storage::disk('public')->exists($imagePath)) {
            return asset('storage/'.$imagePath);
        }

        return null;
    }

    /**
     * Public category tree JSON.
     */
    public function tree(): JsonResponse
    {
        $categories = $this->cacheService->getTree();

        return response()
            ->json(['categories' => $categories])
            ->header('Cache-Control', 'public, max-age=300');
    }
}
