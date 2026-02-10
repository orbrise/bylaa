<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AdService;
use App\Services\ContentService;
use App\Services\WishlistService;
use Inertia\Inertia;
use Inertia\Response;

class AdListingController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected WishlistService $wishlistService,
        protected ContentService $contentService
    ) {}

    /**
     * Display the category/ads listing page.
     */
    public function index(?string $slug = null): Response
    {
        $category = null;
        $ads = collect([]);
        $resultsCount = 0;
        $spotlightAds = [];
        $packageAds = ['groups' => []];
        $normalAdsPaginated = null;

        // Visitor city from session (for location-based ad ordering: same-city ads first)
        $visitorCity = visitor_location('city');

        if ($slug) {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($category) {
                // 1. Spotlight ads (simple packages with is_spotlight=true)
                $spotlightCollection = $this->adService->loadSpotlightAdsForCategory($slug, $visitorCity);
                $spotlightFormatted = $this->adService->formatAds($spotlightCollection, false, true);
                $spotlightAds = collect($spotlightFormatted)->map(function ($ad) {
                    $img = $ad['images'][0] ?? null;
                    $imageUrl = $img['image_url'] ?? asset('assets/images/no-image-available.jpg');
                    return [
                        'id' => $ad['id'],
                        'title' => $ad['title'],
                        'image' => $imageUrl,
                        'link' => route('ad.details', ['slug' => $ad['slug']]),
                    ];
                })->values()->toArray();

                // 2. Package ads (dynamic from simple packages, sorted by sort_order)
                $packageAdsRaw = $this->adService->loadPackageAdsForCategory($slug, $visitorCity);
                $packageAds = [
                    'groups' => collect($packageAdsRaw['groups'] ?? [])->map(function ($group) {
                        return [
                            'key' => $group['key'],
                            'package' => $group['package'] ?? null,
                            'ads' => $this->adService->formatAds($group['ads'] ?? collect([]), false, true),
                        ];
                    })->values()->toArray(),
                ];

                // Collect ad IDs already shown (spotlight + package)
                $excludeIds = $spotlightCollection->pluck('id')->toArray();
                foreach ($packageAdsRaw['groups'] ?? [] as $group) {
                    foreach ($group['ads'] ?? [] as $ad) {
                        $excludeIds[] = $ad->id;
                    }
                }
                $excludeIds = array_unique($excludeIds);

                // 3. Normal ads (paginated 30), excluding featured ones
                $page = (int) request()->input('page', 1);
                $normalAdsPaginated = $this->adService->loadNormalAdsForCategory($slug, $page, 30, $excludeIds, $visitorCity);
                $ads = $normalAdsPaginated->getCollection();
                $resultsCount = $normalAdsPaginated->total();
            }
        } else {
            // Load all active ads if no category specified (ordered by visitor city when set)
            $filters = ['status' => 'active'];
            if ($visitorCity !== null && trim($visitorCity) !== '') {
                $filters['visitor_city'] = $visitorCity;
            }
            $page = (int) request()->input('page', 1);
            $normalAdsPaginated = $this->adService->loadAdsWithRelations($filters, 30, false, $page);
            $ads = $normalAdsPaginated->getCollection();
            $resultsCount = $normalAdsPaginated->total();
        }

        $formattedAds = $this->adService->formatAds($ads);

        $paginationForFrontend = $normalAdsPaginated ? $this->adService->formatPagination($normalAdsPaginated) : null;

        // Load all categories with their children for sidebar
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'children' => $category->activeChildren->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                        ];
                    }),
                ];
            });

        // Build breadcrumb from category hierarchy
        $breadcrumbs = [
            [
                'title' => 'Home',
                'href' => route('home'),
            ],
        ];

        if ($category) {
            // Load category with parent hierarchy
            $category->load('parent');
            
            // Build category path by traversing up the parent chain
            $categoryPath = [];
            $currentCategory = $category;
            
            while ($currentCategory) {
                array_unshift($categoryPath, $currentCategory);
                // Load parent if not already loaded
                if (!$currentCategory->relationLoaded('parent')) {
                    $currentCategory->load('parent');
                }
                $currentCategory = $currentCategory->parent;
            }

            // Add each category level to breadcrumb
            foreach ($categoryPath as $cat) {
                $breadcrumbs[] = [
                    'title' => $cat->name,
                    'href' => route('categoryListing', ['slug' => $cat->slug]),
                ];
            }
        }

        // Resolve category content (one row per category+subcategory; location updates same row)
        $categoryContent = null;
        if ($category) {
            $categoryId = $category->parent_id ? $category->parent_id : $category->id;
            $subcategoryId = $category->parent_id ? $category->id : null;
            $categoryContent = $this->contentService->getResolvedContent([
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
            ]);
        } else {
            $categoryContent = $this->contentService->getResolvedContent([]);
        }

        return Inertia::render('web/AdsList', [
            'slug' => $slug,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ] : null,
            'ads' => $formattedAds,
            'spotlightAds' => $spotlightAds ?? [],
            'packageAds' => $packageAds ?? ['groups' => []],
            'pagination' => $paginationForFrontend,
            'resultsCount' => $resultsCount,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs,
            'categoryContent' => $categoryContent,
        ]);
    }
}

