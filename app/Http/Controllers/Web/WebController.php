<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AdService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WebController extends Controller
{
    public function __construct(
        protected AdService $adService,
        protected WishlistService $wishlistService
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

        return Inertia::render('web/AdDetails', [
            'ad' => $adData,
        ]);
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
        // Load categories for selection
        $categories = \App\Models\Category::where('level', 1)
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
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
                        ];
                    }),
                ];
            });

        return Inertia::render('web/PostAd', [
            'categories' => $categories,
        ]);
    }
}

