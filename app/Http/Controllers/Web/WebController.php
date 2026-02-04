<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\AdService;
use App\Services\SubscriptionLimitService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WebController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected WishlistService $wishlistService,
        protected SubscriptionLimitService $subscriptionLimitService
    ) {}

    /**
     * Display the home page.
     */
    public function home(): Response
    {
        return Inertia::render('web/Home');
    }

    /**
     * Display the ad details page.
     */
    public function adDetails(string $slug): Response
    {
        $ad = $this->adService->loadAdBySlug($slug);

        if (!$ad) {
            abort(404);
        }

        // Increment view count
        $ad->incrementViews();

        // Format ad data for frontend with full details
        $adData = $this->adService->formatAd($ad, true);

        // Format images as simple array of URLs for the gallery
        $adData['images'] = array_map(function ($img) {
            return $img['image_url'];
        }, $adData['images']);

        // Add wishlist status
        $adData['is_wishlisted'] = Auth::check() 
            ? $this->wishlistService->isWishlisted($ad->id)
            : false;

        // Fetch similar ads from the same category (excluding current ad)
        $similarAds = [];
        if ($ad->category_id) {
            $similarAdsQuery = $this->adService->loadAdsWithRelations([
                'category_id' => $ad->category_id,
                'status' => 'active',
            ], 10); // Get up to 10 similar ads

            // Filter out the current ad and format them
            $similarAds = collect($similarAdsQuery->items())
                ->filter(function ($similarAd) use ($ad) {
                    return $similarAd->id !== $ad->id;
                })
                ->take(10) // Limit to 10 ads
                ->map(function ($similarAd) {
                    return $this->formatAdForList($similarAd);
                })
                ->values()
                ->toArray();
        }

        // Build breadcrumb from category hierarchy
        $breadcrumbs = [
            [
                'title' => 'Home',
                'href' => route('home'),
            ],
        ];

        if ($ad->category) {
            // Build category path by traversing up the parent chain
            $categoryPath = [];
            $currentCategory = $ad->category;
            
            // Traverse up the parent chain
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

        // Add current ad title (no link)
        $breadcrumbs[] = [
            'title' => $ad->title,
        ];

        // Get next and previous ads from the same category (only id and slug for performance)
        $previousAd = $this->adService->getPreviousAd($ad);
        $nextAd = $this->adService->getNextAd($ad);
        $navigationAds = [
            'previous' => $previousAd,
            'next' => $nextAd,
        ];

        return Inertia::render('web/AdDetails', [
            'ad' => $adData,
            'similarAds' => $similarAds,
            'lastViewedAds' => $similarAds, // Use same data for now as requested
            'breadcrumbs' => $breadcrumbs,
            'navigationAds' => $navigationAds,
        ]);
    }

    /**
     * Format an ad for list display (similar to formatAd but for listing view).
     */
    private function formatAdForList($ad): array
    {
        $formatted = $this->adService->formatAd($ad, false);
        
        // Get primary image or first image from formatted images
        $primaryImage = null;
        if (!empty($formatted['images']) && is_array($formatted['images'])) {
            // Find primary image or use first image
            $primaryImageObj = collect($formatted['images'])->firstWhere('is_primary', true);
            if (!$primaryImageObj && !empty($formatted['images'])) {
                $primaryImageObj = $formatted['images'][0];
            }
            if ($primaryImageObj && isset($primaryImageObj['image_url'])) {
                $primaryImage = $primaryImageObj['image_url'];
            }
        }

        // Format location
        $location = trim(($ad->address ?? '') . ', ' . ($ad->city ?? ''));

        // Format price
        $price = $ad->price ? 'PKR ' . number_format((float) $ad->price, 0) : null;

        // Format category name
        $categoryName = $ad->category ? $ad->category->name : null;

        return [
            'id' => $formatted['id'],
            'slug' => $formatted['slug'],
            'title' => $formatted['title'],
            'description' => $formatted['description'],
            'location' => $location,
            'image' => $primaryImage ?? 'https://via.placeholder.com/400x300?text=No+Image',
            'category' => $categoryName,
            'price' => $price,
            'postedDate' => $ad->created_at->diffForHumans(),
            'attributes' => $formatted['attributes'],
            'is_wishlisted' => $formatted['is_wishlisted'] ?? false,
        ];
    }

    /**
     * Display the my profile page.
     */
    public function myProfile(): Response
    {
        return Inertia::render('web/MyProfile');
    }

    /**
     * Display the post ad page.
     */
    public function postAd(): Response
    {
        // Load categories for selection with nested children
        $categories = \App\Models\Category::where('level', 1)
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with(['children' => function ($subQuery) {
                        $subQuery->where('is_active', true)->orderBy('sort_order');
                    }]);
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
                    'children' => $category->children->map(function ($child) {
                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                            'children' => $child->children->map(function ($grandchild) {
                                return [
                                    'id' => $grandchild->id,
                                    'name' => $grandchild->name,
                                    'slug' => $grandchild->slug,
                                    'icon' => $grandchild->icon,
                                    'color' => $grandchild->color,
                                ];
                            }),
                        ];
                    }),
                ];
            });

        $countries = Country::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'iso_code', 'slug']);

        $user = Auth::user();
        $adLimits = [
            'posts_limit' => null,
            'images_per_ad_limit' => null,
            'current_posts_count' => 0,
            'can_create_ad' => true,
            'upgrade_url' => route('my-account.upgrade'),
        ];
        if ($user) {
            $limits = $this->subscriptionLimitService->getAdLimits($user);
            $adLimits['posts_limit'] = $limits['posts_per_account'];
            $adLimits['images_per_ad_limit'] = $limits['images_per_ad'];
            $adLimits['current_posts_count'] = $user->ads()->count();
            $adLimits['can_create_ad'] = $this->subscriptionLimitService->canCreateAd($user);
        }

        return Inertia::render('web/PostAd', [
            'categories' => $categories,
            'countries' => $countries->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'iso_code' => $c->iso_code, 'slug' => $c->slug])->toArray(),
            'googlePlaceApiKey' => config('services.google.place_api_key'),
            'adLimits' => $adLimits,
        ]);
    }

    /**
     * Display the seller profile page.
     */
    public function sellerProfile(string $id): Response
    {
        // Find seller by ID (assuming seller is a User model)
        $seller = \App\Models\User::find($id);

        if (!$seller) {
            abort(404);
        }

        // Format seller data for the profile page
        $sellerData = [
            'id' => $seller->id,
            'name' => $seller->name,
            'location' => $seller->city ?? $seller->address ?? 'Unknown',
            'profilePicture' => $seller->avatar ?? 'https://picsum.photos/seed/' . $seller->id . '/200/200.jpg',
            'followers' => $seller->followers_count ?? 0,
            'following' => $seller->following_count ?? 0,
            'registered' => $seller->created_at ? $seller->created_at->diffForHumans() : 'Unknown',
            'description' => $seller->bio ?? '',
            'company' => $seller->company ?? '',
            'contactPerson' => $seller->name,
            'address' => $seller->address ?? '',
            'fullDescription' => $seller->bio ?? '',
        ];

        return Inertia::render('web/SellerProfile', [
            'seller' => $sellerData,
        ]);
    }

    /**
     * Display the sitemap page.
     */
    public function sitemap(): Response
    {
        // Load all active categories with their subcategories
        $categories = \App\Models\Category::where('level', 1)
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order')
                    ->with(['activeChildren' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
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
                    'description' => $category->description,
                    'subcategories' => $category->activeChildren->map(function ($subcategory) {
                        return [
                            'id' => $subcategory->id,
                            'name' => $subcategory->name,
                            'slug' => $subcategory->slug,
                            'icon' => $subcategory->icon,
                            'color' => $subcategory->color,
                            'description' => $subcategory->description,
                            'subcategories' => $subcategory->activeChildren->map(function ($nestedSubcategory) {
                                return [
                                    'id' => $nestedSubcategory->id,
                                    'name' => $nestedSubcategory->name,
                                    'slug' => $nestedSubcategory->slug,
                                    'icon' => $nestedSubcategory->icon,
                                    'color' => $nestedSubcategory->color,
                                    'description' => $nestedSubcategory->description,
                                ];
                            }),
                        ];
                    }),
                ];
            });

        // Load all active pages
        $pages = \App\Models\Page::where('is_active', true)
            ->orderBy('title')
            ->get()
            ->map(function ($page) {
                return [
                    'id' => $page->id,
                    'title' => $page->title,
                    'slug' => $page->slug,
                ];
            });

        return Inertia::render('web/Sitemap', [
            'categories' => $categories,
            'pages' => $pages,
        ]);
    }
}

