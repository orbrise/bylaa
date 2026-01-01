<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AdService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AdListingController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected WishlistService $wishlistService
    ) {}

    /**
     * Display the category/ads listing page.
     */
    public function index(?string $slug = null): Response
    {
        $category = null;
        $ads = collect([]);
        $resultsCount = 0;

        if ($slug) {
            $category = Category::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if ($category) {
                $ads = $this->adService->loadAdsForCategory($slug);
                $resultsCount = $ads->total();
            }
        } else {
            // Load all active ads if no category specified
            $ads = $this->adService->loadAdsWithRelations(['status' => 'active']);
            $resultsCount = $ads->total();
        }

        $formattedAds = $this->adService->formatAds($ads);
        
        // Add wishlist status to each ad
        if (Auth::check()) {
            $wishlistedIds = $this->wishlistService->getWishlistedAdIds();
            $formattedAds = array_map(function ($ad) use ($wishlistedIds) {
                $ad['is_wishlisted'] = in_array($ad['id'], $wishlistedIds);
                return $ad;
            }, $formattedAds);
        } else {
            $formattedAds = array_map(function ($ad) {
                $ad['is_wishlisted'] = false;
                return $ad;
            }, $formattedAds);
        }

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

        return Inertia::render('web/AdsList', [
            'slug' => $slug,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ] : null,
            'ads' => $formattedAds,
            'pagination' => $this->adService->formatPagination($ads),
            'resultsCount' => $resultsCount,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }
}

