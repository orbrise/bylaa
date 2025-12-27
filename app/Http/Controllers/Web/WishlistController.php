<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\AdService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    public function __construct(
        protected WishlistService $wishlistService,
        protected AdService $adService
    ) {}

    /**
     * Toggle wishlist status for an ad.
     */
    public function toggle(Request $request, int $adId)
    {
        $result = $this->wishlistService->toggle($adId);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('message', $result['message']);
    }

    /**
     * Get wishlist status for multiple ads.
     */
    public function getStatus(Request $request)
    {
        $adIds = $request->input('ad_ids', []);
        
        if (empty($adIds) || !Auth::check()) {
            return response()->json(['wishlisted' => []]);
        }

        $wishlistedIds = $this->wishlistService->getWishlistedAdIds();
        
        $result = [];
        foreach ($adIds as $adId) {
            $result[$adId] = in_array($adId, $wishlistedIds);
        }

        return response()->json(['wishlisted' => $result]);
    }

    /**
     * Display the user's wishlist page.
     */
    public function index(): Response
    {
        $user = Auth::user();
        
        $ads = $this->wishlistService->getWishlistedAds($user->id);

        return Inertia::render('web/MyWishlist', [
            'ads' => $this->adService->formatAds($ads),
            'pagination' => $this->adService->formatPagination($ads),
        ]);
    }

    /**
     * Display the user's favorite ads page.
     */
    public function favorites(): Response
    {
        $user = Auth::user();
        
        $ads = $this->wishlistService->getWishlistedAds($user->id);

        // Add wishlist status to each ad
        $formattedAds = $this->adService->formatAds($ads);
        $formattedAds = array_map(function ($ad) {
            $ad['is_wishlisted'] = true; // All ads on this page are wishlisted
            return $ad;
        }, $formattedAds);

        return Inertia::render('web/MyFavoriteAds', [
            'ads' => $formattedAds,
            'pagination' => $this->adService->formatPagination($ads),
        ]);
    }

    /**
     * Remove an ad from wishlist.
     */
    public function destroy(int $adId)
    {
        $removed = $this->wishlistService->remove($adId);

        if ($removed) {
            return response()->json([
                'success' => true,
                'message' => 'Removed from wishlist',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to remove from wishlist',
        ], 400);
    }
}
