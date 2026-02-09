<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SubscriptionLimitService
{
    public const LIMIT_POSTS_PER_ACCOUNT = 'posts_per_account';
    public const LIMIT_IMAGES_PER_AD = 'images_per_ad';

    /**
     * Get the subscription that defines limits for the user.
     * Uses active user subscription, or falls back to Free Account.
     */
    public function getEffectiveSubscription(User $user): ?Subscription
    {
        $userSubscription = $user->activeSubscription;
        if ($userSubscription && $userSubscription->subscription) {
            return $userSubscription->subscription;
        }
        return Subscription::where('title', 'Free Account')->first();
    }

    /**
     * Get ad-related limits for the user (posts per account, images per ad).
     * Values come from subscription features with limit_key/limit_value.
     * null = unlimited.
     *
     * @return array{ posts_per_account: ?int, images_per_ad: ?int }
     */
    public function getAdLimits(User $user): array
    {
        $subscription = $this->getEffectiveSubscription($user);
        if (!$subscription) {
            return [
                'posts_per_account' => 1,
                'images_per_ad' => 5,
            ];
        }

        $features = $subscription->features()
            ->whereNotNull('limit_key')
            ->whereIn('limit_key', [self::LIMIT_POSTS_PER_ACCOUNT, self::LIMIT_IMAGES_PER_AD])
            ->get();

        $limits = [
            'posts_per_account' => null,
            'images_per_ad' => null,
        ];
        foreach ($features as $f) {
            if ($f->limit_key === self::LIMIT_POSTS_PER_ACCOUNT) {
                $limits['posts_per_account'] = $f->limit_value;
            }
            if ($f->limit_key === self::LIMIT_IMAGES_PER_AD) {
                $limits['images_per_ad'] = $f->limit_value;
            }
        }
        return $limits;
    }

    /**
     * Check if user can create a new ad (under posts limit).
     * Only active ads count toward the limit; inactive/deleted ads do not.
     */
    public function canCreateAd(User $user): bool
    {
        $limits = $this->getAdLimits($user);
        $postsLimit = $limits['posts_per_account'];
        if ($postsLimit === null) {
            return true;
        }
        $activeCount = $user->ads()->where('status', 'active')->count();
        return $activeCount < $postsLimit;
    }

    /**
     * Check if adding more images would exceed the images_per_ad limit.
     * Returns true if allowed.
     */
    public function canAddImages(User $user, int $currentImageCount, int $addingCount): bool
    {
        $limits = $this->getAdLimits($user);
        $imagesLimit = $limits['images_per_ad'];
        if ($imagesLimit === null) {
            return true;
        }
        return ($currentImageCount + $addingCount) <= $imagesLimit;
    }
}
