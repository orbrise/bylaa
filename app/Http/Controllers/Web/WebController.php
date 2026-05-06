<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\AdService;
use App\Services\CacheService;
use App\Services\ContentService;
use App\Services\QueryCacheService;
use App\Services\SubscriptionLimitService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class WebController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected ContentService $contentService,
        protected WishlistService $wishlistService,
        protected SubscriptionLimitService $subscriptionLimitService,
        protected CacheService $cacheService,
        protected QueryCacheService $queryCache,
    ) {}

    /**
     * Display the home page.
     */
    public function home(): Response
    {
        // Each home block is cached on its own key so a write to one model only
        // invalidates the relevant block (ads vs packages vs content).
        $featuredAdsLimit = max(1, (int) config('web.featured_ads_initial', env('FEATURED_ADS_INITIAL', 24)));

        $featuredAds = $this->queryCache->remember(
            'ads.home_featured',
            ['limit' => $featuredAdsLimit],
            null,
            function () use ($featuredAdsLimit): array {
                $featuredAdsQuery = $this->adService->loadAdsWithRelations([
                    'status' => 'active',
                    'has_packages' => true,
                    'skip_city_boost_filter' => true,
                    'order_by_latest_package' => true,
                ], $featuredAdsLimit, true);

                return collect($featuredAdsQuery->items())->map(function ($ad) {
                    try {
                        return $this->formatAdForFeatured($ad);
                    } catch (\Exception $e) {
                        Log::warning('Error formatting featured ad: '.$e->getMessage(), [
                            'ad_id' => $ad->id ?? null,
                        ]);

                        return null;
                    }
                })->filter()->values()->toArray();
            }
        );

        $packages = $this->queryCache->remember(
            'pkg.list',
            ['type' => 0],
            null,
            function (): array {
                return \App\Models\Package::where('type', 0)
                    ->where('status', 1)
                    ->get()
                    ->map(fn ($package) => [
                        'id' => $package->id,
                        'title' => $package->title,
                        'icon' => $package->icon,
                        'slug' => $package->slug,
                        'ribbon_color' => $package->ribbon_color,
                    ])
                    ->toArray();
            }
        );

        $recentAds = $this->queryCache->remember(
            'ads.home_recent',
            ['limit' => 10],
            null,
            function (): array {
                $recentAdsQuery = $this->adService->loadAdsWithRelations([
                    'status' => 'active',
                ], 10, false);

                return collect($recentAdsQuery->items())->map(function ($ad) {
                    try {
                        return $this->formatAdForRecent($ad);
                    } catch (\Exception $e) {
                        Log::warning('Error formatting recent ad: '.$e->getMessage(), [
                            'ad_id' => $ad->id ?? null,
                        ]);

                        return null;
                    }
                })->filter()->values()->toArray();
            }
        );

        $categoryContent = $this->queryCache->remember(
            'content.home',
            [],
            null,
            fn () => $this->contentService->getResolvedContent([])
        );

        // Auth-only fields (is_wishlisted) are stripped from the shared cache and
        // overlaid here per request so personalised flags stay correct.
        $featuredAds = $this->overlayWishlistFlags($featuredAds);
        $recentAds = $this->overlayWishlistFlags($recentAds);

        return Inertia::render('web/Home', [
            'featuredAds' => $featuredAds,
            'packages' => $packages,
            'recentAds' => $recentAds,
            'categoryContent' => $categoryContent,
            'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
            'googlePlaceApiKey' => config('services.google.place_api_key'),
        ]);
    }

    /**
     * Overlay per-user wishlist flags onto a list of formatted ads.
     * The shared cache strips this flag; we recompute it cheaply per request.
     *
     * @param  array<int, array<string, mixed>>  $ads
     * @return array<int, array<string, mixed>>
     */
    private function overlayWishlistFlags(array $ads): array
    {
        if ($ads === []) {
            return $ads;
        }

        $userId = Auth::id();
        if (! $userId) {
            foreach ($ads as &$ad) {
                $ad['is_wishlisted'] = false;
            }
            unset($ad);

            return $ads;
        }

        $ids = array_values(array_filter(array_map(static fn ($ad) => $ad['id'] ?? null, $ads)));
        if ($ids === []) {
            return $ads;
        }

        $wishlistedIds = $this->wishlistService->getWishlistedAdIds($userId, $ids);
        $set = array_flip($wishlistedIds);

        foreach ($ads as &$ad) {
            $ad['is_wishlisted'] = isset($set[(int) ($ad['id'] ?? 0)]);
        }
        unset($ad);

        return $ads;
    }

    /**
     * Header search: return ads matching query, optionally sorted by distance from lat/lng.
     */
    public function searchAds(Request $request): JsonResponse
    {
        $q = $request->input('q', '');
        $lat = $request->has('lat') ? (float) $request->input('lat') : null;
        $lng = $request->has('lng') ? (float) $request->input('lng') : null;
        $city = $request->filled('city') ? trim($request->input('city')) : null;
        $limit = min(max((int) $request->input('limit', 15), 1), 30);
        $visitorGeo = $request->session()->get('visitor_geo');
        $visitorCity = is_array($visitorGeo) ? ($visitorGeo['city'] ?? null) : null;

        $ads = $this->queryCache->remember(
            'ads.search',
            [
                'q' => (string) $q,
                'lat' => $lat,
                'lng' => $lng,
                'city' => $city,
                'limit' => $limit,
            ],
            $this->queryCache->visitorCityScope($visitorCity),
            fn () => $this->adService->searchAds($q, $lat, $lng, $limit, $city, $visitorCity)
        );

        return response()->json(['ads' => $ads]);
    }

    /**
     * Store visitor location from client-side geo API (used when server sees localhost).
     */
    public function storeVisitorLocation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ip' => 'required|string|max:45',
            'country' => 'nullable|string|max:100',
            'country_code' => 'nullable|string|max:10',
            'region' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'lat' => 'nullable|numeric',
            'lng' => 'nullable|numeric',
            'timezone' => 'nullable|string|max:50',
        ]);

        $request->session()->put('visitor_geo', [
            'ip' => $validated['ip'],
            'country' => $validated['country'] ?? null,
            'country_code' => $validated['country_code'] ?? null,
            'region' => $validated['region'] ?? null,
            'city' => $validated['city'] ?? null,
            'lat' => isset($validated['lat']) ? (float) $validated['lat'] : null,
            'lng' => isset($validated['lng']) ? (float) $validated['lng'] : null,
            'timezone' => $validated['timezone'] ?? null,
        ]);

        return response()->json(['ok' => true]);
    }

    /**
     * Display the ad details page.
     */
    public function adDetails(Request $request): Response
    {
        $slug = (string) $request->route('slug');

        // Load + increment-views always run (view counters cannot be cached).
        $ad = $this->adService->loadAdBySlug($slug);

        if (! $ad) {
            abort(404);
        }

        $ad->incrementViews();

        // Heavy formatting (relations -> arrays) is cached per slug; auth-only
        // wishlist flag is overlaid below.
        $payload = $this->queryCache->remember(
            'ads.details',
            ['slug' => $slug],
            null,
            function () use ($ad): array {
                $adData = $this->adService->formatAd($ad, true, true);

                $adData['images'] = array_values(array_map(function ($img) {
                    return [
                        'main_image_url' => $img['main_image_url'] ?? $img['image_url'] ?? null,
                        'mobile_thumb_image_url' => $img['mobile_thumb_image_url'] ?? $img['thumb_image_url'] ?? $img['image_url'] ?? null,
                        'thumb_image_url' => $img['thumb_image_url'] ?? $img['image_url'] ?? null,
                        'image_url' => $img['image_url'] ?? null,
                    ];
                }, $adData['images']));

                // Strip user-scoped flag from cached payload; we re-apply per request.
                unset($adData['is_wishlisted']);

                $breadcrumbs = [[
                    'title' => 'Home',
                    'href' => web_route('home'),
                ]];

                if ($ad->category) {
                    $categoryPath = [];
                    $currentCategory = $ad->category;
                    while ($currentCategory) {
                        array_unshift($categoryPath, $currentCategory);
                        if (! $currentCategory->relationLoaded('parent')) {
                            $currentCategory->load('parent');
                        }
                        $currentCategory = $currentCategory->parent;
                    }
                    foreach ($categoryPath as $cat) {
                        $breadcrumbs[] = [
                            'title' => $cat->name,
                            'href' => web_route('listing', ['slug' => $cat->slug]),
                        ];
                    }
                }

                $breadcrumbs[] = ['title' => $ad->title];

                $previousAd = $this->adService->getPreviousAd($ad);
                $nextAd = $this->adService->getNextAd($ad);

                return [
                    'ad' => $adData,
                    'breadcrumbs' => $breadcrumbs,
                    'navigationAds' => [
                        'previous' => $previousAd,
                        'next' => $nextAd,
                    ],
                ];
            }
        );

        $similarAds = [];
        if ($ad->category_id) {
            $similarAds = $this->queryCache->remember(
                'ads.similar',
                ['ad_id' => (int) $ad->id, 'category_id' => (int) $ad->category_id],
                null,
                function () use ($ad): array {
                    $similarAdsQuery = $this->adService->loadAdsWithRelations([
                        'category_id' => $ad->category_id,
                        'status' => 'active',
                    ], 10);

                    return collect($similarAdsQuery->items())
                        ->filter(fn ($similarAd) => $similarAd->id !== $ad->id)
                        ->take(10)
                        ->map(fn ($similarAd) => $this->formatAdForList($similarAd))
                        ->values()
                        ->toArray();
                }
            );
        }

        $adData = $payload['ad'];
        $adData['is_wishlisted'] = Auth::check()
            ? $this->wishlistService->isWishlisted((int) $ad->id)
            : false;

        $similarAds = $this->overlayWishlistFlags($similarAds);

        return Inertia::render('web/AdDetails', [
            'ad' => $adData,
            'similarAds' => $similarAds,
            'lastViewedAds' => $similarAds,
            'breadcrumbs' => $payload['breadcrumbs'],
            'navigationAds' => $payload['navigationAds'],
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
        if (! empty($formatted['images']) && is_array($formatted['images'])) {
            // Find primary image or use first image
            $primaryImageObj = collect($formatted['images'])->firstWhere('is_primary', true);
            if (! $primaryImageObj && ! empty($formatted['images'])) {
                $primaryImageObj = $formatted['images'][0];
            }
            if ($primaryImageObj && (isset($primaryImageObj['mobile_thumb_image_url']) || isset($primaryImageObj['thumb_image_url']) || isset($primaryImageObj['image_url']))) {
                $primaryImage = $primaryImageObj['mobile_thumb_image_url'] ?? $primaryImageObj['thumb_image_url'] ?? $primaryImageObj['image_url'];
            }
        }

        // Format location
        $location = trim(($ad->address ?? '').', '.($ad->city ?? ''));

        // Format price
        $price = $ad->price ? 'PKR '.number_format((float) $ad->price, 0) : null;

        // Format category name
        $categoryName = $ad->category ? $ad->category->name : null;

        return [
            'id' => $formatted['id'],
            'slug' => $formatted['slug'],
            'title' => $formatted['title'],
            'description' => $formatted['description'],
            'location' => $location,
            'image' => $primaryImage ?? asset('assets/images/no-image-available.jpg'),
            'category' => $categoryName,
            'price' => $price,
            'postedDate' => $ad->created_at->diffForHumans(),
            'attributes' => $formatted['attributes'],
            'is_wishlisted' => $formatted['is_wishlisted'] ?? false,
        ];
    }

    /**
     * Format an ad for featured display (home page).
     */
    private function formatAdForFeatured($ad): array
    {
        try {
            $formatted = $this->adService->formatAd($ad, false, true); // Load packages

            // Get primary image or first image from formatted images
            $primaryImage = null;
            $imageCount = 0;
            if (! empty($formatted['images']) && is_array($formatted['images'])) {
                $imageCount = count($formatted['images']);
                // Find primary image or use first image
                $primaryImageObj = collect($formatted['images'])->firstWhere('is_primary', true);
                if (! $primaryImageObj && ! empty($formatted['images'])) {
                    $primaryImageObj = $formatted['images'][0];
                }
                if ($primaryImageObj && (isset($primaryImageObj['mobile_thumb_image_url']) || isset($primaryImageObj['thumb_image_url']) || isset($primaryImageObj['image_url']))) {
                    $primaryImage = $primaryImageObj['mobile_thumb_image_url'] ?? $primaryImageObj['thumb_image_url'] ?? $primaryImageObj['image_url'];
                    // Ensure URL is absolute or starts with /
                    if ($primaryImage && ! str_starts_with($primaryImage, 'http') && ! str_starts_with($primaryImage, '/')) {
                        $primaryImage = '/'.$primaryImage;
                    }
                }
            }

            // Format location
            $location = trim(($ad->address ?? '').', '.($ad->city ?? ''));
            if (empty($location) || $location === ',') {
                $location = 'Location not specified';
            }

            // Format price
            $price = $ad->price ? 'AED '.number_format((float) $ad->price, 0) : null;

            // Format category name
            $categoryName = 'Uncategorized';
            if ($ad->category) {
                $categoryName = $ad->category->name ?? 'Uncategorized';
            } elseif (isset($formatted['category']) && is_array($formatted['category'])) {
                $categoryName = $formatted['category']['name'] ?? 'Uncategorized';
            } elseif (isset($formatted['category']) && is_string($formatted['category'])) {
                $categoryName = $formatted['category'];
            }

            return [
                'id' => $formatted['id'] ?? $ad->id,
                'slug' => $formatted['slug'] ?? $ad->slug,
                'title' => $formatted['title'] ?? $ad->title,
                'description' => $formatted['description'] ?? $ad->description ?? '',
                'location' => $location,
                'image' => $primaryImage ?? asset('assets/images/no-image-available.jpg'),
                'imageCount' => $imageCount,
                'images' => $formatted['images'] ?? [],
                'category' => $categoryName,
                'price' => $price,
                'postedDate' => $ad->created_at ? $ad->created_at->diffForHumans() : '',
                'views' => $ad->views ?? $formatted['views'] ?? 0,
                'messages' => 0, // TODO: Add messages count
                'favorites' => 0, // TODO: Add favorites count
                'simple_packages' => $formatted['simple_packages'] ?? [],
                'is_wishlisted' => $formatted['is_wishlisted'] ?? false,
            ];
        } catch (\Exception $e) {
            Log::error('Error formatting featured ad: '.$e->getMessage(), [
                'ad_id' => $ad->id ?? null,
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Format an ad for recent ads display (mobile horizontal scroll).
     */
    private function formatAdForRecent($ad): array
    {
        try {
            $formatted = $this->adService->formatAd($ad, false, false); // No packages needed

            // Get primary image or first image
            $primaryImage = null;
            if (! empty($formatted['images']) && is_array($formatted['images'])) {
                $primaryImageObj = collect($formatted['images'])->firstWhere('is_primary', true);
                if (! $primaryImageObj && ! empty($formatted['images'])) {
                    $primaryImageObj = $formatted['images'][0];
                }
                if ($primaryImageObj && (isset($primaryImageObj['mobile_thumb_image_url']) || isset($primaryImageObj['thumb_image_url']) || isset($primaryImageObj['image_url']))) {
                    $primaryImage = $primaryImageObj['mobile_thumb_image_url'] ?? $primaryImageObj['thumb_image_url'] ?? $primaryImageObj['image_url'];
                    // Ensure URL is absolute or starts with /
                    if ($primaryImage && ! str_starts_with($primaryImage, 'http') && ! str_starts_with($primaryImage, '/')) {
                        $primaryImage = '/'.$primaryImage;
                    }
                }
            }

            // Format location
            $location = trim(($ad->address ?? '').', '.($ad->city ?? ''));
            if (empty($location) || $location === ',') {
                $location = 'Location not specified';
            }

            // Format price
            $price = $ad->price ? 'AED '.number_format((float) $ad->price, 0) : null;

            // Format category for frontend (name + icon/color for RecentAdsSection)
            $categoryName = 'Uncategorized';
            if ($ad->category) {
                $categoryName = $ad->category->name ?? 'Uncategorized';
            } elseif (isset($formatted['category']) && is_array($formatted['category'])) {
                $categoryName = $formatted['category']['name'] ?? 'Uncategorized';
            } elseif (isset($formatted['category']) && is_string($formatted['category'])) {
                $categoryName = $formatted['category'];
            }

            $categoryData = null;
            if ($ad->category) {
                if (! $ad->category->relationLoaded('parent')) {
                    $ad->category->load('parent');
                }
                $parent = $ad->category->parent;
                $categoryData = [
                    'id' => $ad->category->id,
                    'name' => $ad->category->name,
                    'slug' => $ad->category->slug,
                    'icon' => $ad->category->icon,
                    'color' => $ad->category->color,
                    'parent' => $parent ? [
                        'id' => $parent->id,
                        'name' => $parent->name,
                        'slug' => $parent->slug,
                        'icon' => $parent->icon,
                        'color' => $parent->color,
                    ] : null,
                ];
            } elseif (isset($formatted['category']) && is_array($formatted['category'])) {
                $categoryData = [
                    'id' => $formatted['category']['id'] ?? 0,
                    'name' => $formatted['category']['name'] ?? $categoryName,
                    'slug' => $formatted['category']['slug'] ?? '',
                    'icon' => $formatted['category']['icon'] ?? null,
                    'color' => $formatted['category']['color'] ?? null,
                    'parent' => $formatted['category']['parent'] ?? null,
                ];
            }

            return [
                'id' => $formatted['id'] ?? $ad->id,
                'slug' => $formatted['slug'] ?? $ad->slug,
                'title' => $formatted['title'] ?? $ad->title,
                'description' => $formatted['description'] ?? $ad->description ?? '',
                'location' => $location,
                'image' => $primaryImage ?? asset('assets/images/no-image-available.jpg'),
                'category' => $categoryName,
                'categoryData' => $categoryData,
                'price' => $price,
                'postedDate' => $ad->created_at ? $ad->created_at->diffForHumans() : '',
                'created_at' => $ad->created_at ? $ad->created_at->toISOString() : '',
                'is_wishlisted' => $formatted['is_wishlisted'] ?? false,
            ];
        } catch (\Exception $e) {
            Log::error('Error formatting recent ad: '.$e->getMessage(), [
                'ad_id' => $ad->id ?? null,
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Display the my profile page.
     */
    public function myProfile(): Response
    {
        $user = Auth::user();
        $profileData = null;
        $profileDisplay = null;
        $favouriteAds = [];
        $favouriteAdsPagination = null;

        if ($user && $user instanceof \App\Models\User) {
            $user->load('address.country', 'address.state');

            $followers = $user->followers()
                ->orderBy('user_follows.created_at', 'desc')
                ->limit(10)
                ->get(['users.id', 'users.name', 'users.profile_image']);

            $followersList = $followers->map(function ($u) {
                $name = $u->name ?? 'User';
                $parts = preg_split('/\s+/', trim($name), 3);
                $initial = count($parts) >= 2
                    ? mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1))
                    : mb_strtoupper(mb_substr($name, 0, 2));
                if ($initial === '') {
                    $initial = 'U';
                }

                return [
                    'id' => $u->id,
                    'name' => $name,
                    'profile_image_url' => $u->profile_image ? asset('storage/'.$u->profile_image) : null,
                    'initial' => $initial,
                ];
            })->toArray();

            $profileData = [
                'profile_image_url' => $user->profile_image_url,
                'registered_at' => $user->created_at?->format('d/m/y'),
                'followers_count' => $user->followers()->count(),
                'rating' => 0,
                'followers_list' => $followersList,
            ];

            // Profile tab: account, contact, imprint (read-only display)
            $address = $user->address;
            $profileDisplay = [
                'account' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'username' => $user->username,
                    'form_of_address' => $user->form_of_address,
                    'birthday' => $user->birthday ? (is_string($user->birthday) ? $user->birthday : $user->birthday->format('Y-m-d')) : null,
                    'company_name' => $user->company_name,
                ],
                'contact' => $address ? [
                    'street' => $address->street,
                    'postcode' => $address->postcode,
                    'city' => $address->city,
                    'website' => $address->website,
                    'phone_number' => $address->phone_number,
                    'country_id' => $address->country_id,
                    'state_id' => $address->state_id,
                    'country_name' => $address->country?->name,
                    'state_name' => $address->state?->name,
                ] : null,
                'profile' => [
                    'profile_image_url' => $user->profile_image_url,
                    'about' => $user->about,
                    'imprint' => $user->imprint,
                    'display_european_dispute' => (bool) $user->display_european_dispute,
                    'share_favorites' => (bool) $user->share_favorites,
                ],
            ];

            $wishlisted = $this->wishlistService->getWishlistedAds($user->id, 20);
            $favouriteAds = $this->adService->formatAds($wishlisted);
            $favouriteAds = array_map(function ($ad) {
                $ad['is_wishlisted'] = true;

                return $ad;
            }, $favouriteAds);
            $favouriteAdsPagination = $this->adService->formatPagination($wishlisted);
        }

        return Inertia::render('web/accounts/MyProfile', [
            'profile_data' => $profileData,
            'profile_display' => $profileDisplay,
            'favourite_ads' => $favouriteAds,
            'favourite_ads_pagination' => $favouriteAdsPagination,
        ]);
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
            'upgrade_url' => web_route('my-account.upgrade'),
        ];
        if ($user) {
            $limits = $this->subscriptionLimitService->getAdLimits($user);
            $adLimits['posts_limit'] = $limits['posts_per_account'];
            $adLimits['images_per_ad_limit'] = $limits['images_per_ad'];
            $adLimits['current_posts_count'] = $user->ads()->where('status', 'active')->count();
            $adLimits['can_create_ad'] = $this->subscriptionLimitService->canCreateAd($user);
        }

        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

        return Inertia::render('web/PostAd', [
            'categories' => $categories,
            'countries' => $countries->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'iso_code' => $c->iso_code, 'slug' => $c->slug])->toArray(),
            'googlePlaceApiKey' => config('services.google.place_api_key'),
            'adLimits' => $adLimits,
            'pageContent' => $pageContent,
        ]);
    }

    /**
     * Display the seller profile page.
     */
    public function sellerProfile(Request $request): Response
    {
        $id = (string) $request->route('id');

        $sellerData = $this->queryCache->remember(
            'seller.public',
            ['id' => $id],
            null,
            function () use ($id): ?array {
                $seller = \App\Models\User::with(['address.country', 'address.state'])
                    ->withCount(['followers', 'following'])
                    ->find($id);

                if (! $seller) {
                    return null;
                }

                return $this->buildPublicSellerPayload($seller);
            }
        );

        if ($sellerData === null) {
            abort(404);
        }

        // Auth-only flag overlaid per request.
        $sellerData['is_following'] = Auth::check()
            ? \App\Models\User::find($sellerData['id'])?->isFollowedBy(Auth::id()) ?? false
            : false;

        return Inertia::render('web/SellerProfile', [
            'seller' => $sellerData,
        ]);
    }

    /**
     * Build the publicly-cacheable seller payload (no per-user flags).
     *
     * @return array<string, mixed>
     */
    private function buildPublicSellerPayload(\App\Models\User $seller): array
    {
        $addr = $seller->address;
        $addressParts = [];
        if ($addr) {
            if (! empty($addr->street)) {
                $addressParts[] = $addr->street;
            }
            if (! empty($addr->postcode) || ! empty($addr->city)) {
                $addressParts[] = trim(($addr->postcode ?? '').' '.($addr->city ?? ''));
            }
            if ($addr->state) {
                $addressParts[] = $addr->state->name ?? '';
            }
            if ($addr->country) {
                $addressParts[] = $addr->country->name ?? '';
            }
        }
        $addressString = implode(', ', array_filter($addressParts)) ?: null;

        $location = $addressString
            ?? ($addr?->city ?? null)
            ?? ($addr?->street ?? null)
            ?? '';

        // City for display: strip leading numbers, postcodes, street prefixes (e.g. "123", "54000 Lahore", "No. 5 Block A", "Block 5 Lahore")
        $cityRaw = $addr?->city ?? null;
        $cityDisplay = $cityRaw;
        if ($cityDisplay) {
            $cityDisplay = preg_replace('/^(?:No\.?\s*|#\s*)?[\d\s\-\.\/]+/i', '', $cityDisplay);
            $cityDisplay = preg_replace('/^Block\s+[\w\-]+\s*/i', '', $cityDisplay);
            $cityDisplay = trim($cityDisplay);
            $cityDisplay = $cityDisplay !== '' ? $cityDisplay : null;
        }

        return [
            'id' => $seller->id,
            'name' => $seller->name,
            'location' => $location,
            'city' => $cityDisplay,
            'country' => $addr?->country?->name ?? null,
            'profilePicture' => $seller->profile_image_url ?? ('https://picsum.photos/seed/'.$seller->id.'/200/200.jpg'),
            'profile_image' => $seller->profile_image,
            'profile_image_url' => $seller->profile_image_url,
            'followers' => (int) $seller->followers_count,
            'following' => (int) $seller->following_count,
            // is_following is set per-request after cache hit (auth-only flag).
            'registered' => $seller->created_at ? $seller->created_at->diffForHumans() : 'Unknown',
            'description' => $seller->about ?? '',
            'company' => $seller->company_name ?? '',
            'contactPerson' => $seller->name,
            'address' => $addressString ?? '',
            'fullDescription' => $seller->about ?? '',
            'imprint' => $seller->imprint ?? '',
        ];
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
            'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
            'categoriesTree' => $this->cacheService->getTree(),
        ]);
    }
}
