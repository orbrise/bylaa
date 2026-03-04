<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserReviewNotification extends Notification implements ShouldQueue, ShouldBroadcast
{
    use Queueable;

    public function __construct(
        public string $reviewerName,
        public string $adTitle,
        public ?string $link = null
    ) {}

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if ($notifiable instanceof \App\Models\User) {
            if ($notifiable->wantsNotification('user_reviews', 'email')) {
                $channels[] = 'mail';
            }
            if ($notifiable->wantsNotification('user_reviews', 'push')) {
                $channels[] = 'broadcast';
            }
        }
        return $channels;
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'user_review',
            'reviewer_name' => $this->reviewerName,
            'ad_title' => $this->adTitle,
            'link' => $this->link,
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->reviewerName . ' left a review on your ad';
        $body = 'Someone you previously contacted has left a review on your ad: ' . $this->adTitle;
        $mail = (new MailMessage)
            ->subject($title)
            ->line($body);
        if ($this->link) {
            $mail->action('View review', $this->link);
        }
        return $mail;
    }

    public function toBroadcast(object $notifiable): \Illuminate\Notifications\Messages\BroadcastMessage
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'id' => $this->id ?? null,
            'type' => 'user_review',
            'data' => $this->toArray($notifiable),
            'created_at' => now()->toIso8601String(),
        ]);
    }

}
