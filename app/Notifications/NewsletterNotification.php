<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewsletterNotification extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $body,
        public ?string $link = null
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if ($notifiable instanceof \App\Models\User) {
            if ($notifiable->wantsNotification('newsletter', 'email')) {
                $channels[] = 'mail';
            }
            if ($notifiable->wantsNotification('newsletter', 'push')) {
                $channels[] = 'broadcast';
            }
        }
        return $channels;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'newsletter',
            'title' => $this->title,
            'body' => $this->body,
            'link' => $this->link,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->title)
            ->line($this->body);
        if ($this->link) {
            $mail->action('View', $this->link);
        }
        return $mail;
    }

    public function toBroadcast(object $notifiable): \Illuminate\Notifications\Messages\BroadcastMessage
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'id' => $this->id ?? null,
            'type' => 'newsletter',
            'data' => $this->toArray($notifiable),
            'created_at' => now()->toIso8601String(),
        ]);
    }

}
