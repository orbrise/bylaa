<?php

namespace App\Notifications;

use App\Models\ChatMessage;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Sent when a user receives a chat message.
 * - Always stored in database (appears in Notification Centre).
 * - Push (broadcast) sent only when user has "Messages" push setting on.
 * - Email sent only when user has "Messages" email setting on.
 *
 * Runs synchronously (no queue): DB + push broadcast are immediate.
 */
class ChatMessageReceivedNotification extends Notification implements ShouldBroadcast
{
    public function __construct(
        public ChatMessage $message
    ) {
        $this->message->load(['sender:id,name,profile_image', 'conversation:id,ad_id', 'conversation.ad:id,title,slug', 'media']);
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];
        if ($notifiable instanceof \App\Models\User) {
            if ($notifiable->wantsNotification('messages', 'email')) {
                $channels[] = 'mail';
            }
            if ($notifiable->wantsNotification('messages', 'push')) {
                $channels[] = 'broadcast';
            }
        }
        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $payload = $this->buildPayload();
        $sender = $payload['sender_name'] ?? 'Someone';
        $body = $payload['body'] ?? '';
        $ad = $payload['ad'] ?? null;
        $adTitle = $ad['title'] ?? 'an ad';

        return (new MailMessage)
            ->subject($sender . ' sent you a message')
            ->line($sender . ' sent you a message about "' . $adTitle . '".')
            ->line($body)
            ->action('View message', url('/my-account/messages'));
    }

    /**
     * Data stored in the notifications table.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return $this->buildPayload();
    }

    /**
     * Broadcast payload (live push to user channel).
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return (new BroadcastMessage([
            'id' => $this->id ?? null,
            'type' => 'chat_message_received',
            'data' => $this->buildPayload(),
            'created_at' => now()->toIso8601String(),
        ]))->onConnection('sync');
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPayload(): array
    {
        $sender = $this->message->sender;
        $conversation = $this->message->conversation;
        $ad = $conversation->ad;

        return [
            'message_id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $sender?->name ?? 'Someone',
            'sender_avatar' => $sender?->profile_image_url ?? null,
            'body' => $this->message->body,
            'type' => $this->message->type,
            'ad' => $ad ? [
                'id' => $ad->id,
                'title' => $ad->title,
                'slug' => $ad->slug,
            ] : null,
            'created_at' => $this->message->created_at->toIso8601String(),
        ];
    }
}
