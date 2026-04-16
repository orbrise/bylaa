<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountUpdateNotification extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public string $subtype,
        public string $title,
        public string $body,
        public ?string $link = null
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

        return (new MailMessage)
            ->subject($this->title)
            ->markdown('emails.notifications.account-update', [
                'title' => $this->title,
                'body' => $this->body,
                'greeting' => $greeting,
                'actionText' => $this->link ? 'View' : null,
                'actionUrl' => $this->link,
                'appName' => config('app.name'),
            ]);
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
