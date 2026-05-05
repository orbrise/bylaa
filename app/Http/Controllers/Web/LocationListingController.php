<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AdService;
use App\Services\CacheService;
use App\Services\ContentService;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class LocationListingController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected ContentService $contentService,
        protected CacheService $cacheService,
    ) {}

    /**
     * Reserved first-path segments so app_url/{slug} does not override other routes.
     */
    private const RESERVED_SLUGS = [
        'category', 'categoryListing', 'ad', 'seller', 'my-profile', 'post', 'packages', 'page',
        'cart', 'checkout', 'ads', 'my-account', 'wishlist', 'auth', 'search', 'api', 'sitemap',
        'contact-us', 'privacy-policy', 'terms', 'anti-scam', 'login', 'register', 'location',
        'visitor-location', 'post', 'settings',
    ];

    /**
     * Display ads listing for a location (state, city, or city--area slug).
     * URL: app_url/{locationname} — slug can be state, city, or city--area.
     * Same data shape as AdsList for reuse of AdListing component.
     */
    public function index(string $slug): Response
    {
        $slug = trim($slug);
        if ($slug === '' || in_array(strtolower($slug), self::RESERVED_SLUGS, true)) {
            abort(404, 'Location not found');
        }

        $page = (int) request()->input('page', 1);
        [$paginator, $locationTitle] = $this->adService->loadAdsForLocation($slug, $page, 30);

        if ($paginator === null || $locationTitle === null) {
            abort(404, 'Location not found');
        }

        $ads = $paginator->getCollection();
        $formattedAds = $this->adService->formatAds($ads);
        $paginationForFrontend = $this->adService->formatPagination($paginator);
        $resultsCount = $paginator->total();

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

        $breadcrumbs = [
            ['title' => 'Home', 'href' => web_route('home')],
            ['title' => $locationTitle, 'href' => request()->url()],
        ];

        $locationContext = $this->contentService->getLocationContextFromSlug($slug);
        $categoryContent = $this->contentService->getResolvedContent($locationContext);

        return Inertia::render('web/LocationAdsList', [
            'locationSlug' => $slug,
            'locationTitle' => $locationTitle,
            'ads' => $formattedAds,
            'pagination' => $paginationForFrontend,
            'resultsCount' => $resultsCount,
            'categories' => $categories,
            'breadcrumbs' => $breadcrumbs,
            'categoryContent' => $categoryContent,
        ]);
    }

    /**
     * Get locations section data for the default country (JSON API).
     * Top locations = top states; Popular locations = top cities; Alphabet = all cities by letter.
     */
    public function locationsSection(): JsonResponse
    {
        $payload = $this->cacheService->getLocationsSectionPayload();

        return response()
            ->json($payload)
            ->header('Cache-Control', 'public, max-age=300');
    }

    /**
     * Location tree for default country: states → cities → city areas (JSON API).
     * Used by LocationList.vue (sidebar) via fetch after page load.
     */
    public function locationsTree(): JsonResponse
    {
        $payload = $this->cacheService->getLocationsTreePayload();

        return response()
            ->json($payload)
            ->header('Cache-Control', 'public, max-age=300');
    }
}
