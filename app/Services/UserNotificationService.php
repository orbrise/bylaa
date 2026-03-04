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
            Log::error('UserNotificationService::sendNewsletter failed: ' . $e->getMessage());
        }
    }

    /**
     * Send account update notification.
     * Subtypes: subscription_created, subscription_near_expire, account_created
     * Push and email are checked separately in the notification – may send both, one, or neither.
     * Always stored in database.
     */
    public function sendAccountUpdate(
        User $user,
        string $subtype,
        string $title,
        string $body,
        ?string $link = null
    ): void {
        try {
            $user->notify(new AccountUpdateNotification($subtype, $title, $body, $link));
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAccountUpdate failed: ' . $e->getMessage());
        }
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
            Log::error('UserNotificationService::sendUserReview failed: ' . $e->getMessage());
        }
    }
}
