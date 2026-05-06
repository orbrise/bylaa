<?php

namespace App\Services;

use App\Models\Wishlist;
use App\Models\Ad;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistService
{
    /**
     * Toggle wishlist status for an ad.
     */
    public function toggle(int $adId, ?int $userId = null): array
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return [
                'success' => false,
                'message' => 'User must be authenticated',
            ];
        }

        $ad = Ad::findOrFail($adId);

        $wishlist = Wishlist::where('user_id', $userId)
            ->where('ad_id', $adId)
            ->first();

        if ($wishlist) {
            // Remove from wishlist
            $wishlist->delete();
            return [
                'success' => true,
                'is_wishlisted' => false,
                'message' => 'Removed from wishlist',
            ];
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $userId,
                'ad_id' => $adId,
            ]);
            return [
                'success' => true,
                'is_wishlisted' => true,
                'message' => 'Added to wishlist',
            ];
        }
    }

    /**
     * Check if an ad is wishlisted by the current user.
     */
    public function isWishlisted(int $adId, ?int $userId = null): bool
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return false;
        }

        return Wishlist::where('user_id', $userId)
            ->where('ad_id', $adId)
            ->exists();
    }

    /**
     * Get wishlisted ad IDs for a user. When `$onlyAdIds` is provided, the
     * query is narrowed via `whereIn` so we don't pull the user's whole
     * wishlist when we only care about a small visible page of ads.
     *
     * @param  array<int, int>|null  $onlyAdIds
     * @return array<int, int>
     */
    public function getWishlistedAdIds(?int $userId = null, ?array $onlyAdIds = null): array
    {
        $userId = $userId ?? Auth::id();

        if (! $userId) {
            return [];
        }

        $query = Wishlist::where('user_id', $userId);

        if ($onlyAdIds !== null) {
            $onlyAdIds = array_values(array_unique(array_map('intval', $onlyAdIds)));
            if ($onlyAdIds === []) {
                return [];
            }
            $query->whereIn('ad_id', $onlyAdIds);
        }

        return $query->pluck('ad_id')
            ->map(static fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Get wishlisted ads for a user with pagination.
     */
    public function getWishlistedAds(?int $userId = null, int $perPage = 20)
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return collect([])->paginate($perPage);
        }

        return Ad::join('wishlists', 'ads.id', '=', 'wishlists.ad_id')
            ->where('wishlists.user_id', $userId)
            ->select('ads.*')
            ->with([
                'images' => function ($query) {
                    $query->orderBy('is_primary', 'desc')->orderBy('sort_order', 'asc');
                },
                'category',
            ])
            ->orderBy('wishlists.created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Remove an ad from wishlist.
     */
    public function remove(int $adId, ?int $userId = null): bool
    {
        $userId = $userId ?? Auth::id();
        
        if (!$userId) {
            return false;
        }

        return Wishlist::where('user_id', $userId)
            ->where('ad_id', $adId)
            ->delete() > 0;
    }
}

