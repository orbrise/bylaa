<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\AccountUpdateNotification;
use App\Notifications\NewsletterNotification;
use App\Notifications\UserReviewNotification;
use Illuminate\Support\Facades\Log;

/**
 * Central service for sending user notifications via Email and Push (app).
 * Respects user notification settings (messages, newsletter, account_updates, user_reviews).
 * All app notifications are stored in the database (Laravel notifications table).
 */
class UserNotificationService
{
    private const ROUTE_ACCOUNT_UPDATES = 'my-account.notifications';

    private const ROUTE_MY_PURCHASE = 'my-account.my-purchase';

    private const ROUTE_MY_ADS = 'my-account.my-ads';

    private const ROUTE_POST_AD = 'post';

    /**
     * Send incoming message notification (handled by ChatMessageReceivedNotification).
     * Use ChatService which calls $recipient->notify() directly.
     * This method is for consistency if we want to route through the service.
     */
    public function sendIncomingMessage(User $user, array $payload): void
    {
        // ChatMessageReceivedNotification is triggered from ChatService.
        // No-op here; kept for API consistency.
    }

    /**
     * Send newsletter notification.
     * Push and email are checked separately in the notification – may send both, one, or neither.
     * Always stored in database.
     */
    public function sendNewsletter(User $user, string $title, string $body, ?string $link = null): void
    {
        try {
            $user->notify(new NewsletterNotification($title, $body, $link));
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendNewsletter failed: '.$e->getMessage());
        }
    }

    /**
     * Send account update notification.
     * Subtypes: subscription_created, subscription_near_expire, account_created
     * Push and email are checked separately in the notification – may send both, one, or neither.
     * Always stored in database.
     *
     * @param  array<string, mixed>|null  $mailContext  Optional view data for HTML-only mail templates (e.g. subscription_created).
     */
    public function sendAccountUpdate(
        User $user,
        string $subtype,
        string $title,
        string $body,
        ?string $link = null,
        ?array $mailContext = null
    ): void {
        try {
            $user->notify(new AccountUpdateNotification($subtype, $title, $body, $link, $mailContext));
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAccountUpdate failed: '.$e->getMessage());
        }
    }

    /**
     * Send registration welcome notification.
     */
    public function sendRegistrationWelcome(User $user): void
    {
        $this->sendAccountUpdate(
            $user,
            'account_created',
            'Welcome to '.config('app.name'),
            'Your account has been created successfully. Start posting ads and exploring!',
            route(self::ROUTE_POST_AD)
        );
    }

    /**
     * Send account/profile/password update notification.
     */
    public function sendAccountChanged(User $user, string $title, string $body): void
    {
        $this->sendAccountUpdate(
            $user,
            'account_changed',
            $title,
            $body,
            route(self::ROUTE_ACCOUNT_UPDATES)
        );
    }

    /**
     * Send ad package purchase confirmation notification.
     */
    public function sendAdPackagePurchased(User $user, int $packagesCount): void
    {
        $title = 'Ad package purchase confirmed';
        $body = $packagesCount === 1
            ? 'Your ad package purchase was successful. 1 package was added to your ad.'
            : "Your ad package purchase was successful. {$packagesCount} packages were added to your ads.";

        $this->sendAccountUpdate(
            $user,
            'ad_package_purchased',
            $title,
            $body,
            route(self::ROUTE_MY_PURCHASE)
        );
    }

    /**
     * Send ad activation notification.
     */
    public function sendAdActivated(User $user, string $adTitle): void
    {
        $this->sendAccountUpdate(
            $user,
            'ad_activated',
            'Your ad is now active',
            'Your ad "'.$adTitle.'" is now active and visible to buyers.',
            route(self::ROUTE_MY_ADS)
        );
    }

    /**
     * Send user review notification (when someone adds a review on user's ad).
     * Push and email are checked separately in the notification – may send both, one, or neither.
     * Always stored in database.
     * Call this when a review is created, e.g. in ReviewController or ReviewService:
     *   app(UserNotificationService::class)->sendUserReview($adOwner, $reviewer->name, $ad->title, $adUrl);
     */
    public function sendUserReview(User $user, string $reviewerName, string $adTitle, ?string $link = null): void
    {
        try {
            $user->notify(new UserReviewNotification($reviewerName, $adTitle, $link));
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendUserReview failed: '.$e->getMessage());
        }
    }
}
