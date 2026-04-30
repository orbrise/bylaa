<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountUpdateNotification extends Notification implements ShouldBroadcast, ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $subtype,
        public string $title,
        public string $body,
        public ?string $link = null,
        /**
         * Extra variables for HTML mail views (e.g. subscription_created billing/plan rows).
         *
         * @var array<string, mixed>|null
         */
        public ?array $mailContext = null,
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if ($notifiable instanceof \App\Models\User) {
            if ($notifiable->wantsNotification('account_updates', 'email')) {
                $channels[] = 'mail';
            }
            if ($notifiable->wantsNotification('account_updates', 'push')) {
                $channels[] = 'broadcast';
            }
        }

        return $channels;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'account_update',
            'subtype' => $this->subtype,
            'title' => $this->title,
            'body' => $this->body,
            'link' => $this->link,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $name = trim((string) data_get($notifiable, 'name', ''));
        $greeting = $name !== '' ? "Hello {$name}," : 'Hello,';
        $ctx = $this->mailContext ?? [];

        if ($this->subtype === 'ad_package_purchased') {
            $viewData = $this->buildCommonEmailViewData($ctx);

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.ad-package-purchased', $viewData);
        }

        if ($this->subtype === 'ad_activated') {
            $viewData = $this->buildCommonEmailViewData($ctx);

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.ad-activated', $viewData);
        }

        if ($this->subtype === 'account_reset_password') {
            $broker = config('auth.defaults.passwords');
            $expireMinutes = (int) config('auth.passwords.'.$broker.'.expire', 60);
            $viewData = $this->buildCommonEmailViewData($ctx, [
                'appName' => config('app.name'),
                'expiresInMinutes' => $ctx['expiresInMinutes'] ?? $expireMinutes,
                'salutationName' => $name !== '' ? $name : 'there',
                'resetUrl' => $this->link,
                'brandDisplay' => strtolower($this->firstBrandWord((string) config('app.name'))),
            ]);

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-reset-password', $viewData);
        }

        if ($this->subtype === 'subscription_created') {
            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.subscription-created', $ctx);
        }

        if ($this->subtype === 'account_created') {
            $appName = (string) config('app.name');
            $brandWord = strtoupper($this->firstBrandWord($appName));
            $firstName = $name !== '' ? explode(' ', $name)[0] : null;
            $viewData = $this->buildCommonEmailViewData($ctx, [
                'appName' => $appName,
                'brandShortUpper' => $brandWord,
                'firstName' => $firstName,
                'postUrl' => $this->link ?: route('post'),
                'exploreUrl' => route('categoryListing'),
            ]);

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-created', $viewData);
        }

        $markdownTemplate = $this->templateForSubtype();
        if ($markdownTemplate === 'emails.notifications.account-update') {
            $viewData = $this->buildCommonEmailViewData($ctx, [
                'body' => $this->body,
                'exploreUrl' => $this->link ?: route('categoryListing'),
                'postAdUrl' => route('post'),
                'listing1Url' => $this->link ?: route('categoryListing'),
                'listing2Url' => $this->link ?: route('categoryListing'),
                'listing3Url' => $this->link ?: route('categoryListing'),
                'tip1Url' => url('/anti-scam'),
                'tip2Url' => $this->link ?: route('categoryListing'),
                'unsubscribeUrl' => url('/my-account/notifications'),
                'facebookUrl' => config('app.social_facebook_url', '#'),
                'instagramUrl' => config('app.social_instagram_url', '#'),
                'twitterUrl' => config('app.social_twitter_url', '#'),
            ]);

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-update', $viewData);
        }

        return (new MailMessage)
            ->subject($this->title)
            ->markdown($markdownTemplate, [
                'title' => $this->title,
                'body' => $this->body,
                'greeting' => $greeting,
                'actionText' => $this->link ? 'View' : null,
                'actionUrl' => $this->link,
                'appName' => config('app.name'),
            ]);
    }

    /**
     * @param  array<string, mixed>  $ctx
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function buildCommonEmailViewData(array $ctx, array $overrides = []): array
    {
        $appName = trim((string) ($ctx['appName'] ?? config('app.name')));
        $brandWord = $this->firstBrandWord($appName);
        $supportAddr = trim((string) ($ctx['supportAddr'] ?? $ctx['supportEmail'] ?? config('mail.support_email', 'support@bylaa.com')));

        return array_merge([
            'appName' => $appName,
            'brandDisplay' => strtolower($brandWord),
            'brandShortUpper' => strtoupper($brandWord),
            'supportEmail' => $supportAddr,
            'supportAddr' => $supportAddr,
            'supportHref' => 'mailto:'.$supportAddr,
            'supportMailto' => 'mailto:'.$supportAddr,
            'supportPhoneDisplay' => $ctx['supportPhoneDisplay'] ?? $ctx['supportPhone'] ?? config('app.support_phone', '+971 50 000 0000'),
            'supportPhoneTelHref' => $ctx['supportPhoneTelHref'] ?? $ctx['supportPhoneTel'] ?? config('app.support_phone_tel', 'tel:+971500000000'),
            'whatsappHref' => $ctx['whatsappHref'] ?? $ctx['whatsappSupportUrl'] ?? config('app.whatsapp_support_url', 'https://wa.me/971500000000'),
            'fbUrl' => $ctx['fbUrl'] ?? $ctx['socialFacebookUrl'] ?? config('app.social_facebook_url', '#'),
            'igUrl' => $ctx['igUrl'] ?? $ctx['socialInstagramUrl'] ?? config('app.social_instagram_url', '#'),
            'twUrl' => $ctx['twUrl'] ?? $ctx['socialTwitterUrl'] ?? config('app.social_twitter_url', '#'),
            'facebookUrl' => $ctx['facebookUrl'] ?? $ctx['fbUrl'] ?? $ctx['socialFacebookUrl'] ?? config('app.social_facebook_url', '#'),
            'instagramUrl' => $ctx['instagramUrl'] ?? $ctx['igUrl'] ?? $ctx['socialInstagramUrl'] ?? config('app.social_instagram_url', '#'),
            'twitterUrl' => $ctx['twitterUrl'] ?? $ctx['twUrl'] ?? $ctx['socialTwitterUrl'] ?? config('app.social_twitter_url', '#'),
            'copyrightYear' => (int) date('Y'),
        ], $ctx, $overrides);
    }

    private function firstBrandWord(string $appName): string
    {
        $first = explode(' ', $appName)[0] ?? '';
        $first = trim($first);

        return $first !== '' ? $first : 'bylaa';
    }

    private function templateForSubtype(): string
    {
        return match ($this->subtype) {
            'account_created' => 'emails.notifications.account-created',
            'account_changed' => 'emails.notifications.account-changed',
            'account_reset_password' => 'emails.notifications.account-reset-password',
            'ad_package_purchased' => 'emails.notifications.ad-package-purchased',
            'ad_activated' => 'emails.notifications.ad-activated',
            'subscription_created' => 'emails.notifications.subscription-created',
            'subscription_near_expire' => 'emails.notifications.subscription-near-expire',
            default => 'emails.notifications.account-update',
        };
    }

    public function toBroadcast(object $notifiable): \Illuminate\Notifications\Messages\BroadcastMessage
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'id' => $this->id ?? null,
            'type' => 'account_update',
            'data' => $this->toArray($notifiable),
            'created_at' => now()->toIso8601String(),
        ]);
    }
}
