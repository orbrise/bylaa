<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use App\Models\Ad;
use App\Models\User;
use App\Notifications\AccountUpdateNotification;
use App\Notifications\NewsletterNotification;
use App\Notifications\UserReviewNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Central service for sending user notifications via Email and Push (app).
 * Respects user notification settings (messages, newsletter, account_updates, user_reviews).
 * All app notifications are stored in the database (Laravel notifications table).
 */
class UserNotificationService
{
    public function __construct(
        protected AdService $adService,
    ) {}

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
        try {
            // ChatMessageReceivedNotification is triggered from ChatService.
            // No-op here; kept for API consistency.
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendIncomingMessage failed: '.$e->getMessage());
        }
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
            $mailContext = $this->withDefaultMailContext($mailContext);
            if ($subtype === 'subscription_created') {
                $mailContext = $this->normalizeSubscriptionCreatedContext($user, $mailContext, $link);
            }
            $user->notify(new AccountUpdateNotification($subtype, $title, $body, $link, $mailContext));
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAccountUpdate failed: '.$e->getMessage());
        }
    }

    /**
     * @param  array<string, mixed>|null  $mailContext
     * @return array<string, mixed>
     */
    private function withDefaultMailContext(?array $mailContext): array
    {
        $contact = SettingsHelper::mailContactDefaults();

        return array_merge([
            'supportEmail' => $contact['supportEmail'],
            'supportPhone' => $contact['supportPhone'],
            'supportPhoneTel' => $contact['supportPhoneTel'],
            'whatsappSupportUrl' => $contact['whatsappSupportUrl'],
            'socialFacebookUrl' => config('app.social_facebook_url', '#'),
            'socialInstagramUrl' => config('app.social_instagram_url', '#'),
            'socialTwitterUrl' => config('app.social_twitter_url', '#'),
        ], $mailContext ?? []);
    }

    /**
     * @param  array<string, mixed>  $mailContext
     * @return array<string, mixed>
     */
    private function normalizeSubscriptionCreatedContext(User $user, array $mailContext, ?string $link): array
    {
        $appName = trim((string) ($mailContext['appName'] ?? config('app.name')));
        $brandWord = $this->firstBrandWord($appName);
        $contact = SettingsHelper::mailContactDefaults();
        $supportEmail = trim((string) ($mailContext['supportEmail'] ?? $contact['supportEmail']));
        $name = trim((string) ($mailContext['userName'] ?? $user->name ?? ''));
        $activated = trim((string) ($mailContext['activatedOn'] ?? ''));
        $validUntil = trim((string) ($mailContext['validUntilDate'] ?? ($mailContext['expiresOn'] ?? '')));
        $amount = trim((string) ($mailContext['amountPaid'] ?? ''));
        $paymentMethod = trim((string) ($mailContext['paymentMethod'] ?? ''));
        $transactionId = trim((string) ($mailContext['transactionId'] ?? ''));
        $planName = trim((string) ($mailContext['planName'] ?? ''));
        $planStatus = trim((string) ($mailContext['planStatusLabel'] ?? ''));

        return array_merge($mailContext, [
            'appName' => $appName,
            'brandDisplay' => strtolower($brandWord),
            'brandShortUpper' => strtoupper($brandWord),
            'supportAddr' => $supportEmail,
            'supportMailto' => 'mailto:'.$supportEmail,
            'supportPhoneDisplay' => $mailContext['supportPhone'] ?? $contact['supportPhone'],
            'supportPhoneTelHref' => $mailContext['supportPhoneTel'] ?? $contact['supportPhoneTel'],
            'whatsappHref' => $mailContext['whatsappSupportUrl'] ?? $contact['whatsappSupportUrl'],
            'fbUrl' => $mailContext['socialFacebookUrl'] ?? '#',
            'igUrl' => $mailContext['socialInstagramUrl'] ?? '#',
            'twUrl' => $mailContext['socialTwitterUrl'] ?? '#',
            'copyrightYear' => (int) date('Y'),
            'name' => $name !== '' ? $name : 'Member',
            'activated' => $activated !== '' ? $activated : '—',
            'validUntil' => $validUntil !== '' ? $validUntil : '—',
            'amount' => $amount !== '' ? $amount : '—',
            'payMethod' => $paymentMethod !== '' ? $paymentMethod : '—',
            'txId' => $transactionId !== '' ? $transactionId : '—',
            'planNameDisplay' => $planName !== '' ? $planName : 'PRO MEMBER',
            'planStatusDisplay' => $planStatus !== '' ? $planStatus : 'Active',
            'postUrl' => $mailContext['postAdUrl'] ?? route(self::ROUTE_POST_AD),
            'benefitsButtonUrl' => $mailContext['exploreBenefitsUrl'] ?? ($mailContext['benefitsUrl'] ?? ($link ?? url('/my-account'))),
        ]);
    }

    private function firstBrandWord(string $appName): string
    {
        $first = explode(' ', $appName)[0] ?? '';
        $first = trim($first);

        return $first !== '' ? $first : 'bylaa';
    }

    /**
     * View data for emails.magic-login (shared with local template preview).
     *
     * @return array<string, mixed>
     */
    public function magicLoginMailViewData(string $actionUrl, ?string $userName = null, ?string $appName = null): array
    {
        $ctx = $this->withDefaultMailContext([]);
        $appName = trim((string) ($appName ?? config('app.name')));
        $brandWord = $this->firstBrandWord($appName);
        $nameTrim = $userName !== null ? trim((string) $userName) : '';
        $salutationName = $nameTrim !== '' ? $nameTrim : 'there';

        return [
            'actionUrl' => $actionUrl,
            'userName' => $nameTrim !== '' ? $nameTrim : null,
            'appName' => $appName,
            'salutationName' => $salutationName,
            'brandDisplay' => strtolower($brandWord),
            'brandShortUpper' => strtoupper($brandWord),
            'supportAddr' => $ctx['supportEmail'],
            'supportMailto' => 'mailto:'.$ctx['supportEmail'],
            'supportPhoneDisplay' => $ctx['supportPhone'],
            'supportPhoneTelHref' => $ctx['supportPhoneTel'],
            'whatsappHref' => $ctx['whatsappSupportUrl'],
            'fbUrl' => $ctx['socialFacebookUrl'],
            'igUrl' => $ctx['socialInstagramUrl'],
            'twUrl' => $ctx['socialTwitterUrl'],
            'copyrightYear' => (int) date('Y'),
            'expiresInMinutes' => (int) config('app.magic_link.expires', 1),
        ];
    }

    /**
     * Send magic sign-in link email (always sent; not gated by notification preferences).
     *
     * @throws \Throwable When the view cannot be rendered or mail cannot be sent.
     */
    public function sendMagicLoginLink(User $user, string $actionUrl): void
    {
        $data = $this->magicLoginMailViewData($actionUrl, $user->name);
        $subject = sprintf('Your %s sign-in link', (string) config('app.name'));

        Mail::html(view('emails.magic-login', $data)->render(), function ($message) use ($user, $subject): void {
            $message->to($user->email)->subject($subject);
        });
    }

    /**
     * Send registration welcome notification.
     */
    public function sendRegistrationWelcome(User $user): void
    {
        try {
            $this->sendAccountUpdate(
                $user,
                'account_created',
                'Welcome to '.config('app.name'),
                'Your account has been created successfully. Start posting ads and exploring!',
                route(self::ROUTE_POST_AD)
            );
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendRegistrationWelcome failed: '.$e->getMessage());
        }
    }

    /**
     * Send account/profile/password update notification.
     */
    public function sendAccountChanged(User $user, string $title, string $body): void
    {
        try {
            $this->sendAccountUpdate(
                $user,
                'account_changed',
                $title,
                $body,
                route(self::ROUTE_ACCOUNT_UPDATES)
            );
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAccountChanged failed: '.$e->getMessage());
        }
    }

    /**
     * Send ad package purchase confirmation notification.
     */
    public function sendAdPackagePurchased(User $user, int $packagesCount, ?array $mailContext = null): void
    {
        try {
            $title = 'Ad package purchase confirmed';
            $body = $packagesCount === 1
                ? 'Your ad package purchase was successful. 1 package was added to your ad.'
                : "Your ad package purchase was successful. {$packagesCount} packages were added to your ads.";

            $this->sendAccountUpdate(
                $user,
                'ad_package_purchased',
                $title,
                $body,
                route(self::ROUTE_MY_PURCHASE),
                $mailContext
            );
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAdPackagePurchased failed: '.$e->getMessage());
        }
    }

    /**
     * Send ad activation notification.
     */
    public function sendAdActivated(User $user, string $adTitle, ?Ad $ad = null): void
    {
        try {
            $adRecord = $ad?->loadMissing(['category', 'state', 'country', 'images', 'packages']);
            $adSlug = trim((string) ($adRecord?->slug ?? ''));
            $adUrl = $adSlug !== '' ? route('ad.details', ['slug' => $adSlug]) : route(self::ROUTE_MY_ADS);
            $adPrice = $adRecord?->price !== null ? number_format((float) $adRecord->price, 2) : null;
            $adCategory = trim((string) ($adRecord?->category?->name ?? ''));
            $adLocation = trim((string) ($adRecord?->state?->name ?? $adRecord?->country?->name ?? $adRecord?->city ?? ''));
            $adImageUrl = $adRecord?->images->first()?->thumb_image_url
                ?? $adRecord?->images->first()?->mobile_thumb_image_url
                ?? $adRecord?->images->first()?->detail_image_url
                ?? $adRecord?->images->first()?->image_url
                ?? null;
            $adImageUrl = $this->toAbsoluteUrl($adImageUrl);
            $adCreatedAt = $adRecord?->created_at;

            $this->sendAccountUpdate(
                $user,
                'ad_activated',
                'Your ad is now active',
                'Your ad "'.$adTitle.'" is now active and visible to buyers.',
                $adUrl,
                [
                    'adTitleDisplay' => $adTitle !== '' ? $adTitle : 'Your ad',
                    'adPriceDisplay' => $adPrice !== null ? 'PKR '.$adPrice : '—',
                    'adCategoryDisplay' => $adCategory !== '' ? $adCategory : 'General',
                    'adLocationDisplay' => $adLocation !== '' ? $adLocation : 'PAK',
                    'adPostedDateDisplay' => $adCreatedAt ? $adCreatedAt->format('M j, Y') : now()->format('M j, Y'),
                    'adReferenceDisplay' => $adRecord?->id ? 'BYL-'.$adRecord->id : 'BYL-NA',
                    'adImageUrl' => $adImageUrl,
                    'viewAdUrl' => $adUrl,
                    'boostAdUrl' => route(self::ROUTE_MY_ADS),
                    'explorePackagesUrl' => route(self::ROUTE_MY_PURCHASE),
                    'adActiveSimplePackages' => $adRecord !== null
                        ? $this->adService->activeSimplePackagesForMail($adRecord)
                        : [],
                ]
            );
        } catch (\Throwable $e) {
            Log::error('UserNotificationService::sendAdActivated failed: '.$e->getMessage());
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
            Log::error('UserNotificationService::sendUserReview failed: '.$e->getMessage());
        }
    }

    private function toAbsoluteUrl(?string $value): ?string
    {
        $url = trim((string) $value);
        if ($url === '') {
            return null;
        }

        if (Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }

        return url('/'.ltrim($url, '/'));
    }
}
