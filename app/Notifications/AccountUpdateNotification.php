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

        if ($this->subtype === 'ad_package_purchased') {
            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.ad-package-purchased');
        }

        if ($this->subtype === 'ad_activated') {
            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.ad-activated');
        }

        if ($this->subtype === 'account_reset_password') {
            $broker = config('auth.defaults.passwords');

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-reset-password', [
                    'greeting' => $greeting,
                    'userName' => $name !== '' ? $name : null,
                    'resetUrl' => $this->link,
                    'appName' => config('app.name'),
                    'expiresInMinutes' => (int) config('auth.passwords.'.$broker.'.expire', 60),
                    'supportEmail' => env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com'),
                    'socialFacebookUrl' => env('SOCIAL_FACEBOOK_URL') ?: '#',
                    'socialInstagramUrl' => env('SOCIAL_INSTAGRAM_URL') ?: '#',
                    'socialTwitterUrl' => env('SOCIAL_TWITTER_URL') ?: '#',
                ]);
        }

        if ($this->subtype === 'subscription_created') {
            $ctx = $this->mailContext ?? [];

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.subscription-created', [
                    'userName' => $name !== '' ? $name : null,
                    'actionUrl' => $this->link,
                    'appName' => $ctx['appName'] ?? config('app.name'),
                    'activatedOn' => $ctx['activatedOn'] ?? null,
                    'validUntilDate' => $ctx['validUntilDate'] ?? null,
                    'expiresOn' => $ctx['expiresOn'] ?? null,
                    'planName' => $ctx['planName'] ?? null,
                    'planStatusLabel' => $ctx['planStatusLabel'] ?? null,
                    'amountPaid' => $ctx['amountPaid'] ?? null,
                    'paymentMethod' => $ctx['paymentMethod'] ?? null,
                    'transactionId' => $ctx['transactionId'] ?? null,
                    'postAdUrl' => $ctx['postAdUrl'] ?? null,
                    'exploreBenefitsUrl' => $ctx['exploreBenefitsUrl'] ?? null,
                    'supportEmail' => env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com'),
                    'socialFacebookUrl' => env('SOCIAL_FACEBOOK_URL') ?: '#',
                    'socialInstagramUrl' => env('SOCIAL_INSTAGRAM_URL') ?: '#',
                    'socialTwitterUrl' => env('SOCIAL_TWITTER_URL') ?: '#',
                ]);
        }

        if ($this->subtype === 'account_created') {
            $brandWord = strtoupper(explode(' ', trim((string) config('app.name')))[0] ?: 'BYLAA');

            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-created', [
                    'userName' => $name !== '' ? $name : null,
                    'appName' => config('app.name'),
                    'welcomeBrandUpper' => $brandWord,
                    'postAdUrl' => $this->link ?: route('post'),
                    'listingsUrl' => route('categoryListing'),
                    'supportEmail' => env('MAIL_SUPPORT_EMAIL', 'support@bylaa.com'),
                    'socialFacebookUrl' => env('SOCIAL_FACEBOOK_URL') ?: '#',
                    'socialInstagramUrl' => env('SOCIAL_INSTAGRAM_URL') ?: '#',
                    'socialTwitterUrl' => env('SOCIAL_TWITTER_URL') ?: '#',
                ]);
        }

        $markdownTemplate = $this->templateForSubtype();
        if ($markdownTemplate === 'emails.notifications.account-update') {
            return (new MailMessage)
                ->subject($this->title)
                ->view('emails.notifications.account-update', [
                    'greeting' => $greeting,
                    'listingsUrl' => route('categoryListing'),
                    'postAdUrl' => route('post'),
                    'actionUrl' => $this->link,
                    'body' => $this->body,
                ]);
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
