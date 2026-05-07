<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Package;
use App\Services\AdService;
use App\Services\CacheService;
use App\Services\ContentService;
use App\Services\QueryCacheService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AdListingController extends Controller
{
    /** First-path segments that must not be treated as category/location slug (app_url/{slug}). */
    private const RESERVED_SLUGS = [
        'admin', 'category', 'categoryListing', 'ad', 'seller', 'my-profile', 'post', 'packages', 'page',
        'cart', 'checkout', 'ads', 'my-account', 'wishlist', 'auth', 'search', 'api', 'sitemap',
        'contact-us', 'privacy-policy', 'terms', 'anti-scam', 'login', 'register', 'location',
        'visitor-location', 'settings', 'listing',
    ];

    public function __construct(
        protected AdService $adService,
        protected WishlistService $wishlistService,
        protected ContentService $contentService,
        protected CacheService $cacheService,
        protected QueryCacheService $queryCache,
    ) {}

    /**
     * Resolve a slug to a Category model, with caching. The two-step lookup
     * (exact slug, then trailing-segment LIKE) is the slow bit on listing
     * pages; cached id keeps cold paths to a single indexed find().
     */
    private function resolveCategoryBySlug(string $slug): ?Category
    {
        $id = $this->queryCache->remember(
            'category.resolve',
            ['slug' => $slug],
            null,
            static function () use ($slug): ?int {
                $category = Category::where('slug', $slug)
                    ->where('is_active', true)
                    ->first(['id']);
                if (! $category) {
                    $category = Category::where('is_active', true)
                        ->where('slug', 'like', '%-'.$slug)
                        ->first(['id']);
                }

                return $category?->id;
            }
        );

        if ($id === null) {
            return null;
        }

        return Category::find($id);
    }

    /**
     * Spotlight simple package + first option (price). Stable across requests
     * and only changes when the spotlight package row is edited.
     *
     * @return array{price: float, formatted: string}
     */
    private function getSpotlightPackagePricing(): array
    {
        return $this->queryCache->remember(
            'ads.spotlight_package',
            [],
            null,
            static function (): array {
                $price = 0.0;
                $package = Package::where('type', 0)
                    ->where('is_spotlight', true)
                    ->where('status', 1)
                    ->orderBy('sort_order')
                    ->first();
                if ($package) {
                    $opt = $package->options()->orderBy('sort_order')->first();
                    $price = (float) ($package->price ?? $opt?->price ?? 0);
                }

                return [
                    'price' => $price,
                    'formatted' => default_currency().' '.number_format($price, 2),
                ];
            }
        );
    }

    /**
     * Overlay per-user wishlist flags on a list of formatted ads (cached payload
     * is shared across users so we always recompute this per request).
     *
     * @param  array<int, array<string, mixed>>  $ads
     * @return array<int, array<string, mixed>>
     */
    private function applyWishlistOverlay(array $ads): array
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
        $wishlisted = $this->wishlistService->getWishlistedAdIds($userId, $ids);
        $set = array_flip($wishlisted);
        foreach ($ads as &$ad) {
            $ad['is_wishlisted'] = isset($set[(int) ($ad['id'] ?? 0)]);
        }
        unset($ad);

        return $ads;
    }

    /**
     * Display the ads listing: all ads (/ads), category by slug (app_url/categoryslug), or location by slug (app_url/locationslug).
     * Slug resolves as: category (main or sub) first, then location (state/city/area).
     */
    public function index(Request $request, ?string $slug = null): Response
    {
        $slug = $request->route()->hasParameter('slug')
            ? $request->route('slug')
            : $slug;

        $category = null;
        $locationTitle = null;
        $locationSlug = null;
        $resultsCount = 0;
        $spotlightAds = [];
        $packageAds = ['groups' => []];
        $formattedAds = [];
        $paginationForFrontend = null;

        $visitorCity = visitor_location('city');
        $scope = $this->queryCache->visitorCityScope($visitorCity);

        if ($slug !== null && $slug !== '') {
            if (in_array(strtolower($slug), self::RESERVED_SLUGS, true)) {
                abort(404, 'Not found');
            }

            // 1) Try category (main or sub) by slug – exact match, or direct slug (subcategory without parent prefix)
            $category = $this->resolveCategoryBySlug($slug);

            if ($category) {
                $slug = $category->slug;
                // Parent category (no parent_id): show subcategory page (Category.vue) instead of ads list
                if ($category->parent_id === null) {
                    return app(CategoryController::class)->index($request, $slug);
                }
                // Subcategory: show ads listing (AdsList.vue)
                $rotationContext = [
                    'scope' => 'listing.category',
                    'category_slug' => $slug,
                    'location_slug' => null,
                ];

                $page = (int) request()->input('page', 1);
                $listingFilters = $this->buildListingFiltersFromRequest();

                // Cache the heavy DB+format work for spotlight, package and normal ads
                // as one combined payload keyed by (slug, page, filters, visitorCity).
                $sigParams = [
                    'category_slug' => $slug,
                    'page' => $page,
                    'filters' => $listingFilters,
                ];
                $heavy = $this->queryCache->remember(
                    'ads.listing',
                    $sigParams,
                    $scope,
                    function () use ($slug, $visitorCity, $rotationContext, $page, $listingFilters): array {
                        $spotlightCollection = $this->adService->loadSpotlightAdsForCategoryWithContext($slug, $visitorCity, $rotationContext);
                        $spotlightFormatted = $this->adService->formatAds($spotlightCollection, false, true);
                        $spotlightAds = collect($spotlightFormatted)->map(function ($ad) {
                            $img = $ad['images'][0] ?? null;
                            $imageUrl = $img['thumb_image_url'] ?? $img['image_url'] ?? asset('assets/images/no-image-available.jpg');

                            return [
                                'id' => $ad['id'],
                                'title' => $ad['title'],
                                'image' => $imageUrl,
                                'link' => web_route('ad.details', ['slug' => $ad['slug']]),
                            ];
                        })->values()->toArray();

                        $packageAdsRaw = $this->adService->loadPackageAdsForCategoryWithContext($slug, $visitorCity, $rotationContext);
                        $packageAds = [
                            'groups' => collect($packageAdsRaw['groups'] ?? [])->map(function ($group) {
                                $meta = is_array($group) ? $group : [];

                                return array_merge(
                                    Arr::except($meta, ['ads']),
                                    [
                                        'ads' => $this->adService->formatAds($meta['ads'] ?? collect([]), false, true),
                                    ]
                                );
                            })->values()->toArray(),
                        ];

                        $excludeIds = $spotlightCollection->pluck('id')->toArray();
                        foreach ($packageAdsRaw['groups'] ?? [] as $group) {
                            foreach ($group['ads'] ?? [] as $ad) {
                                $excludeIds[] = $ad->id;
                            }
                        }
                        $excludeIds = array_unique($excludeIds);

                        $normalAdsPaginated = $this->adService->loadNormalAdsForCategory($slug, $page, 10, $excludeIds, $visitorCity, $listingFilters);
                        $formattedNormal = $this->adService->formatAds($normalAdsPaginated->getCollection(), false, true);

                        return [
                            'spotlightAds' => $spotlightAds,
                            'packageAds' => $packageAds,
                            'normalAds' => $formattedNormal,
                            'pagination' => $this->adService->formatPagination($normalAdsPaginated),
                            'resultsCount' => $normalAdsPaginated->total(),
                        ];
                    }
                );

                $spotlightAds = $heavy['spotlightAds'];
                $packageAds = $heavy['packageAds'];
                $formattedAds = $heavy['normalAds'];
                $paginationForFrontend = $heavy['pagination'];
                $resultsCount = $heavy['resultsCount'];
            } else {
                // 2) Try location (state, city, or city area) by slug
                $page = (int) request()->input('page', 1);
                $sigParams = [
                    'location_slug' => $slug,
                    'page' => $page,
                ];
                $heavy = $this->queryCache->remember(
                    'ads.listing',
                    $sigParams,
                    $scope,
                    function () use ($slug, $page): ?array {
                        [$locationPaginator, $locationTitleResolved] = $this->adService->loadAdsForLocation($slug, $page, 10);
                        if ($locationPaginator === null || $locationTitleResolved === null) {
                            return null;
                        }

                        return [
                            'normalAds' => $this->adService->formatAds($locationPaginator->getCollection(), false, true),
                            'pagination' => $this->adService->formatPagination($locationPaginator),
                            'resultsCount' => $locationPaginator->total(),
                            'locationTitle' => $locationTitleResolved,
                        ];
                    }
                );
                if ($heavy === null) {
                    abort(404, 'Not found');
                }
                $locationSlug = $slug;
                $locationTitle = $heavy['locationTitle'];
                $formattedAds = $heavy['normalAds'];
                $paginationForFrontend = $heavy['pagination'];
                $resultsCount = $heavy['resultsCount'];
            }
        } else {
            // No slug: all ads (route /ads)
            $page = (int) request()->input('page', 1);
            $sigParams = ['mode' => 'all', 'page' => $page];
            $heavy = $this->queryCache->remember(
                'ads.listing',
                $sigParams,
                $scope,
                function () use ($visitorCity, $page): array {
                    $filters = ['status' => 'active'];
                    if ($visitorCity !== null && trim($visitorCity) !== '') {
                        $filters['visitor_city'] = $visitorCity;
                    }
                    $normalAdsPaginated = $this->adService->loadAdsWithRelations($filters, 10, true, $page);

                    return [
                        'normalAds' => $this->adService->formatAds($normalAdsPaginated->getCollection(), false, true),
                        'pagination' => $this->adService->formatPagination($normalAdsPaginated),
                        'resultsCount' => $normalAdsPaginated->total(),
                    ];
                }
            );
            $formattedAds = $heavy['normalAds'];
            $paginationForFrontend = $heavy['pagination'];
            $resultsCount = $heavy['resultsCount'];
        }

        // Auth-only flag: overlay wishlist state on every list of ads we just got from cache.
        $formattedAds = $this->applyWishlistOverlay($formattedAds);
        $packageAds['groups'] = array_map(function ($group) {
            if (isset($group['ads']) && is_array($group['ads'])) {
                $group['ads'] = $this->applyWishlistOverlay($group['ads']);
            }

            return $group;
        }, $packageAds['groups'] ?? []);

        $categories = $this->cacheService->getListingSidebarCategories();

        // Build breadcrumb from category hierarchy
        $breadcrumbs = [
            [
                'title' => 'Home',
                'href' => web_route('home'),
            ],
        ];

        if ($category) {
            $category->load('parent');
            $categoryPath = [];
            $currentCategory = $category;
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
        } elseif ($locationTitle !== null) {
            $breadcrumbs[] = [
                'title' => $locationTitle,
                'href' => request()->url(),
            ];
        }

        // Resolve content for wildcards (title/description). Single slug = one of two cases:
        // Case 1: Category or subcategory only (e.g. /for-sale-fashion-beauty) -> pass category_id + subcategory_id
        // Case 2: Location only (e.g. /punjab, /lahore) -> pass state/city/country from location slug
        // Case 3 (category + location) is handled in categoryWithLocation() below.
        $categoryContent = null;
        if ($category) {
            $categoryId = $category->parent_id ? (int) $category->parent_id : (int) $category->id;
            $subcategoryId = $category->parent_id ? (int) $category->id : null;
            $categoryContent = $this->contentService->getResolvedContent([
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
            ]);
        } else {
            $locationContext = $locationSlug ? $this->contentService->getLocationContextFromSlug($locationSlug) : [];
            $categoryContent = $this->contentService->getResolvedContent($locationContext);
        }

        // Wallet balance and spotlight price (for SpotlightSpace: show top-up modal when balance < price)
        $walletBalance = 0.0;
        $walletCurrency = default_currency();
        if (request()->user()) {
            $wallet = request()->user()->wallet;
            if ($wallet) {
                $walletBalance = (float) $wallet->balance;
                $walletCurrency = $wallet->currency ?? $walletCurrency;
            }
        }
        $spotlightPricing = $this->getSpotlightPackagePricing();
        $spotlightPackagePrice = $spotlightPricing['price'];
        $spotlightPriceFormatted = $spotlightPricing['formatted'];

        // Category custom fields and car companies for listing filters (when viewing a category)
        $categoryCustomFields = [];
        $carCompanies = [];
        $initialFilters = $this->getInitialFiltersForView();
        if ($category !== null) {
            $filterData = app(AdController::class)->getCategoryCustomFieldsForListing($category->id);
            $categoryCustomFields = $filterData['customFields'] ?? [];
            $carCompanies = $filterData['carCompanies'] ?? [];
        }

        $this->logListingDataset(
            context: [
                'scope' => 'listing.index',
                'slug' => $slug,
                'category_slug' => $category?->slug,
                'location_slug' => $locationSlug,
                'query' => request()->query(),
            ],
            spotlightAds: $spotlightAds ?? [],
            packageAds: $packageAds ?? ['groups' => []],
            formattedAds: $formattedAds
        );

        return Inertia::render('web/AdsList', [
            'slug' => $slug,
            'category' => $category ? [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ] : null,
            'locationTitle' => $locationTitle,
            'locationSlug' => $locationSlug,
            'categorySlugForUrl' => $category !== null ? $category->slug : null,
            'locationSlugForUrl' => $locationSlug,
            'ads' => $formattedAds,
            'spotlightAds' => $spotlightAds ?? [],
            'packageAds' => $packageAds ?? ['groups' => []],
            'pagination' => $paginationForFrontend,
            'resultsCount' => $resultsCount,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs,
            'categoryContent' => $categoryContent,
            'walletBalance' => $walletBalance,
            'walletCurrency' => $walletCurrency,
            'defaultCurrency' => default_currency(),
            'spotlightPackagePrice' => $spotlightPackagePrice,
            'spotlightPriceFormatted' => $spotlightPriceFormatted,
            'categoryCustomFields' => $categoryCustomFields,
            'carCompanies' => $carCompanies,
            'initialFilters' => $initialFilters,
            'categoriesTree' => $this->cacheService->getTree(),
            'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
        ]);
    }

    /**
     * Build listing filters array from request query for AdService.
     *
     * @return array{price_min?: mixed, price_max?: mixed, with_picture?: bool, attributes?: array<string, string>}
     */
    private function buildListingFiltersFromRequest(): array
    {
        $request = request();
        $filters = [];

        if ($request->filled('price_min') && is_numeric($request->input('price_min'))) {
            $filters['price_min'] = $request->input('price_min');
        }
        if ($request->filled('price_max') && is_numeric($request->input('price_max'))) {
            $filters['price_max'] = $request->input('price_max');
        }
        if ($request->boolean('with_picture')) {
            $filters['with_picture'] = true;
        }

        $attributeSlugs = $request->except(['page', 'slug', 'price_min', 'price_max', 'with_picture']);
        $attributes = [];
        foreach ($attributeSlugs as $key => $value) {
            if (is_string($value) && $value !== '' && $value !== 'all') {
                $attributes[$key] = $value;
            }
        }
        if ($attributes !== []) {
            $filters['attributes'] = $attributes;
        }

        return $filters;
    }

    /**
     * Get initial filter values for the filter modal (from current request query).
     *
     * @return array<string, mixed>
     */
    private function getInitialFiltersForView(): array
    {
        $request = request();
        $exclude = ['page', 'slug', 'price_min', 'price_max', 'with_picture', 'category', 'location'];
        $out = [
            'price_min' => $request->input('price_min', ''),
            'price_max' => $request->input('price_max', ''),
            'with_picture' => $request->boolean('with_picture'),
        ];
        foreach ($request->except($exclude) as $key => $value) {
            $out[$key] = is_string($value) ? $value : '';
        }

        return $out;
    }

    /**
     * Display the filters page (mobile full-screen). Expects query params: category, location (optional),
     * plus any filter params (price_min, price_max, with_picture, etc.) for initial state.
     */
    public function filtersPage(): Response
    {
        $request = request();
        $categorySlug = $request->query('category');
        $locationSlug = $request->query('location');

        $initialFilters = $this->getInitialFiltersForView();

        $cachedCategoryData = $this->queryCache->remember(
            'ads.filters',
            [
                'category' => is_string($categorySlug) ? trim($categorySlug) : null,
                'location' => is_string($locationSlug) ? trim($locationSlug) : null,
            ],
            null,
            function () use ($categorySlug): array {
                $category = null;
                $categoryCustomFields = [];
                $carCompanies = [];

                if ($categorySlug && is_string($categorySlug) && trim($categorySlug) !== '') {
                    $category = $this->resolveCategoryBySlug($categorySlug);
                    if ($category) {
                        $filterData = app(AdController::class)->getCategoryCustomFieldsForListing($category->id);
                        $categoryCustomFields = $filterData['customFields'] ?? [];
                        $carCompanies = $filterData['carCompanies'] ?? [];
                    }
                }

                return [
                    'category' => $category ? [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ] : null,
                    'categoryCustomFields' => $categoryCustomFields,
                    'carCompanies' => $carCompanies,
                ];
            }
        );

        return Inertia::render('web/ListingFiltersPage', [
            'category' => $cachedCategoryData['category'],
            'categorySlugForUrl' => $cachedCategoryData['category']['slug'] ?? null,
            'locationSlugForUrl' => is_string($locationSlug) && trim($locationSlug) !== '' ? trim($locationSlug) : null,
            'categoryCustomFields' => $cachedCategoryData['categoryCustomFields'],
            'carCompanies' => $cachedCategoryData['carCompanies'],
            'initialFilters' => $initialFilters,
        ]);
    }

    /**
     * Display ads for category + location: app_url/{categorySlug}/{locationSlug}.
     * Category and location can be any level (main/sub category, state/city/area).
     */
    public function categoryWithLocation(Request $request): Response
    {
        $categorySlug = trim((string) $request->route('categorySlug'));
        $locationSlug = trim((string) $request->route('locationSlug'));
        if ($categorySlug === '' || $locationSlug === ''
            || in_array(strtolower($categorySlug), self::RESERVED_SLUGS, true)
            || in_array(strtolower($locationSlug), self::RESERVED_SLUGS, true)) {
            abort(404, 'Not found');
        }

        $category = $this->resolveCategoryBySlug($categorySlug);
        if (! $category) {
            abort(404, 'Not found');
        }
        $resolvedCategorySlug = $category->slug;

        $page = (int) request()->input('page', 1);
        $visitorCity = visitor_location('city');
        $scope = $this->queryCache->visitorCityScope($visitorCity);
        $rotationContext = [
            'scope' => 'listing.category_location',
            'category_slug' => $resolvedCategorySlug,
            'location_slug' => $locationSlug,
        ];

        $heavy = $this->queryCache->remember(
            'ads.listing',
            [
                'category_slug' => $resolvedCategorySlug,
                'location_slug' => $locationSlug,
                'page' => $page,
            ],
            $scope,
            function () use ($resolvedCategorySlug, $locationSlug, $page, $visitorCity, $rotationContext): ?array {
                [$paginator, $locTitle] = $this->adService->loadAdsForCategoryAndLocation(
                    $resolvedCategorySlug,
                    $locationSlug,
                    $page,
                    10
                );
                if ($paginator === null || $locTitle === null) {
                    return null;
                }

                $spotlightCollection = $this->adService->loadSpotlightAdsForCategoryWithContext($resolvedCategorySlug, $visitorCity, $rotationContext);
                $spotlightFormatted = $this->adService->formatAds($spotlightCollection, false, true);
                $spotlightAds = collect($spotlightFormatted)->map(function ($ad) {
                    $img = $ad['images'][0] ?? null;
                    $imageUrl = $img['thumb_image_url'] ?? $img['image_url'] ?? asset('assets/images/no-image-available.jpg');

                    return [
                        'id' => $ad['id'],
                        'title' => $ad['title'],
                        'image' => $imageUrl,
                        'link' => web_route('ad.details', ['slug' => $ad['slug']]),
                    ];
                })->values()->toArray();

                $packageAdsRaw = $this->adService->loadPackageAdsForCategoryWithContext($resolvedCategorySlug, $visitorCity, $rotationContext);
                $packageAds = [
                    'groups' => collect($packageAdsRaw['groups'] ?? [])->map(function ($group) {
                        $meta = is_array($group) ? $group : [];

                        return array_merge(
                            Arr::except($meta, ['ads']),
                            [
                                'ads' => $this->adService->formatAds($meta['ads'] ?? collect([]), false, true),
                            ]
                        );
                    })->values()->toArray(),
                ];

                return [
                    'normalAds' => $this->adService->formatAds($paginator->getCollection()),
                    'pagination' => $this->adService->formatPagination($paginator),
                    'resultsCount' => $paginator->total(),
                    'locationTitle' => $locTitle,
                    'spotlightAds' => $spotlightAds,
                    'packageAds' => $packageAds,
                ];
            }
        );

        if ($heavy === null) {
            abort(404, 'Not found');
        }

        $locationTitle = $heavy['locationTitle'];
        $spotlightAds = $heavy['spotlightAds'];
        $packageAds = $heavy['packageAds'];
        $formattedAds = $this->applyWishlistOverlay($heavy['normalAds']);
        $packageAds['groups'] = array_map(function ($group) {
            if (isset($group['ads']) && is_array($group['ads'])) {
                $group['ads'] = $this->applyWishlistOverlay($group['ads']);
            }

            return $group;
        }, $packageAds['groups'] ?? []);
        $paginationForFrontend = $heavy['pagination'];
        $resultsCount = $heavy['resultsCount'];

        $categories = $this->cacheService->getListingSidebarCategories();

        $breadcrumbs = [
            ['title' => 'Home', 'href' => web_route('home')],
            ['title' => $category->name, 'href' => web_route('listing', ['slug' => $resolvedCategorySlug])],
            ['title' => $locationTitle, 'href' => request()->url()],
        ];

        // Case 3: Category/subcategory WITH location (e.g. /for-sale-fashion-beauty/punjab).
        // Pass both category context and location context (state, city, country) so wildcards are replaced.
        $categoryId = $category->parent_id ?: $category->id;
        $subcategoryId = $category->parent_id ? $category->id : null;
        $locationContext = $this->contentService->getLocationContextFromSlug($locationSlug);
        $categoryContent = $this->contentService->getResolvedContent(array_merge(
            [
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
            ],
            $locationContext
        ));
        $walletBalance = 0.0;
        $walletCurrency = default_currency();
        if (request()->user()) {
            $w = request()->user()->wallet;
            if ($w) {
                $walletBalance = (float) $w->balance;
                $walletCurrency = $w->currency ?? $walletCurrency;
            }
        }
        $spotlightPricing = $this->getSpotlightPackagePricing();
        $spotlightPackagePrice = $spotlightPricing['price'];
        $spotlightPriceFormatted = $spotlightPricing['formatted'];

        $filterData = app(AdController::class)->getCategoryCustomFieldsForListing($category->id);
        $categoryCustomFields = $filterData['customFields'] ?? [];
        $carCompanies = $filterData['carCompanies'] ?? [];
        $initialFilters = $this->getInitialFiltersForView();

        $this->logListingDataset(
            context: [
                'scope' => 'listing.category_location',
                'slug' => $resolvedCategorySlug,
                'category_slug' => $resolvedCategorySlug,
                'location_slug' => $locationSlug,
                'query' => request()->query(),
            ],
            spotlightAds: $spotlightAds,
            packageAds: $packageAds,
            formattedAds: $formattedAds
        );

        return Inertia::render('web/AdsList', [
            'slug' => $resolvedCategorySlug,
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'locationTitle' => $locationTitle,
            'locationSlug' => $locationSlug,
            'categorySlugForUrl' => $resolvedCategorySlug,
            'locationSlugForUrl' => $locationSlug,
            'ads' => $formattedAds,
            'spotlightAds' => $spotlightAds,
            'packageAds' => $packageAds,
            'pagination' => $paginationForFrontend,
            'resultsCount' => $resultsCount,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs,
            'categoryContent' => $categoryContent,
            'walletBalance' => $walletBalance,
            'walletCurrency' => $walletCurrency,
            'defaultCurrency' => default_currency(),
            'spotlightPackagePrice' => $spotlightPackagePrice,
            'spotlightPriceFormatted' => $spotlightPriceFormatted,
            'categoryCustomFields' => $categoryCustomFields,
            'carCompanies' => $carCompanies,
            'initialFilters' => $initialFilters,
            'categoriesTree' => $this->cacheService->getTree(),
            'locationsSection' => $this->cacheService->getLocationsSectionPayload(),
        ]);

    }

    /**
     * JSON chunk for infinite scroll. Query: page, filter params (same as listing),
     * plus either category_slug_for_url + location_slug_for_url, or slug (subcategory or location), or neither (/ads).
     */
    public function listingPageJson(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 10;
        $listingFilters = $this->buildListingFiltersFromRequest();
        $visitorCity = visitor_location('city');
        $scope = $this->queryCache->visitorCityScope($visitorCity);

        $categorySlugForUrl = $request->input('category_slug_for_url');
        $locationSlugForUrl = $request->input('location_slug_for_url');
        $rawSlug = $request->input('slug');

        $sigParams = [
            'category_slug' => is_string($categorySlugForUrl) ? trim($categorySlugForUrl) : null,
            'location_slug' => is_string($locationSlugForUrl) ? trim($locationSlugForUrl) : null,
            'raw_slug' => is_string($rawSlug) ? trim($rawSlug) : null,
            'page' => $page,
            'filters' => $listingFilters,
        ];

        $payload = $this->queryCache->remember(
            'ads.listing',
            $sigParams + ['mode' => 'json'],
            $scope,
            function () use ($categorySlugForUrl, $locationSlugForUrl, $rawSlug, $page, $perPage, $visitorCity, $listingFilters): ?array {
                $normalAdsPaginated = null;

                if (is_string($categorySlugForUrl) && trim($categorySlugForUrl) !== ''
                    && is_string($locationSlugForUrl) && trim($locationSlugForUrl) !== '') {
                    $category = $this->resolveCategoryBySlug(trim($categorySlugForUrl));
                    if (! $category) {
                        return null;
                    }
                    $resolvedCategorySlug = $category->slug;
                    [$normalAdsPaginated] = $this->adService->loadAdsForCategoryAndLocation(
                        $resolvedCategorySlug,
                        trim($locationSlugForUrl),
                        $page,
                        $perPage
                    );
                } else {
                    $slug = $rawSlug;
                    if (is_string($slug) && trim($slug) !== '') {
                        $slug = trim($slug);
                        if (in_array(strtolower($slug), self::RESERVED_SLUGS, true)) {
                            return null;
                        }

                        $category = $this->resolveCategoryBySlug($slug);

                        if ($category) {
                            if ($category->parent_id === null) {
                                return null;
                            }
                            $resolvedSlug = $category->slug;
                            $rotationContext = [
                                'scope' => 'listing.category',
                                'category_slug' => $resolvedSlug,
                                'location_slug' => null,
                            ];
                            $spotlightCollection = $this->adService->loadSpotlightAdsForCategoryWithContext($resolvedSlug, $visitorCity, $rotationContext);
                            $packageAdsRaw = $this->adService->loadPackageAdsForCategoryWithContext($resolvedSlug, $visitorCity, $rotationContext);
                            $excludeIds = $spotlightCollection->pluck('id')->toArray();
                            foreach ($packageAdsRaw['groups'] ?? [] as $group) {
                                foreach ($group['ads'] ?? [] as $ad) {
                                    $excludeIds[] = $ad->id;
                                }
                            }
                            $excludeIds = array_unique($excludeIds);
                            $normalAdsPaginated = $this->adService->loadNormalAdsForCategory(
                                $resolvedSlug,
                                $page,
                                $perPage,
                                $excludeIds,
                                $visitorCity,
                                $listingFilters
                            );
                        } else {
                            [$locationPaginator] = $this->adService->loadAdsForLocation($slug, $page, $perPage);
                            $normalAdsPaginated = $locationPaginator;
                        }
                    } else {
                        $filters = ['status' => 'active'];
                        if ($visitorCity !== null && trim($visitorCity) !== '') {
                            $filters['visitor_city'] = $visitorCity;
                        }
                        $normalAdsPaginated = $this->adService->loadAdsWithRelations($filters, $perPage, true, $page);
                    }
                }

                if ($normalAdsPaginated === null) {
                    return null;
                }

                return [
                    'ads' => $this->adService->formatAds($normalAdsPaginated->getCollection(), false, true),
                    'pagination' => $this->adService->formatPagination($normalAdsPaginated),
                ];
            }
        );

        if ($payload === null) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $payload['ads'] = $this->applyWishlistOverlay($payload['ads']);

        return response()->json($payload)->header('Cache-Control', 'no-store');
    }

    /**
     * Write detailed listing payload logs for rotation verification.
     *
     * @param  array<string, mixed>  $context
     * @param  array<int, array<string, mixed>>  $spotlightAds
     * @param  array<string, mixed>  $packageAds
     * @param  array<int, array<string, mixed>>  $formattedAds
     */
    private function logListingDataset(array $context, array $spotlightAds, array $packageAds, array $formattedAds): void
    {
        $sessionId = request()->hasSession() ? request()->session()->getId() : null;
        $userId = request()->user()?->id;

        $packageGroups = collect($packageAds['groups'] ?? [])->map(function ($group) {
            $ads = collect($group['ads'] ?? []);

            return [
                'key' => $group['key'] ?? null,
                'package' => $group['package'] ?? null,
                'ad_ids' => $ads->pluck('id')->values()->all(),
                'ads' => $ads->map(fn ($ad) => [
                    'id' => $ad['id'] ?? null,
                    'title' => $ad['title'] ?? null,
                    'simple_packages' => $ad['simple_packages'] ?? [],
                ])->values()->all(),
            ];
        })->values()->all();

        $normalAds = collect($formattedAds)->map(fn ($ad) => [
            'id' => $ad['id'] ?? null,
            'title' => $ad['title'] ?? null,
            'simple_packages' => $ad['simple_packages'] ?? [],
        ])->values()->all();

        $groupsByKey = collect($packageGroups)->keyBy('key');

        $payload = [
            'session_id' => $sessionId,
            'user_id' => $userId,
            'context' => $context,
            'spot_light' => [
                'ids' => collect($spotlightAds)->pluck('id')->values()->all(),
                'ads' => $spotlightAds,
            ],
            'top_ads' => [
                'ids' => $groupsByKey->get('top-ad')['ad_ids'] ?? [],
                'ads' => $groupsByKey->get('top-ad')['ads'] ?? [],
            ],
            'gallery_ads' => [
                'ids' => $groupsByKey->get('gallery-ad')['ad_ids'] ?? [],
                'ads' => $groupsByKey->get('gallery-ad')['ads'] ?? [],
            ],
            'premium_ads' => [
                'ids' => $groupsByKey->get('premium-ad')['ad_ids'] ?? [],
                'ads' => $groupsByKey->get('premium-ad')['ads'] ?? [],
            ],
            'normal_ads' => [
                'ids' => collect($formattedAds)->pluck('id')->values()->all(),
                'ads' => $normalAds,
            ],
        ];

        $this->adService->writePackagesListingLog($payload);
    }
}
