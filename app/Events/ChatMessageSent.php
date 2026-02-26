<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public ChatMessage $message
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.' . $this->message->conversation_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        $this->message->load(['sender:id,name,profile_image', 'media']);
        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'sender_id' => $this->message->sender_id,
                'body' => $this->message->body,
                'type' => $this->message->type,
                'read_at' => $this->message->read_at?->toIso8601String(),
                'created_at' => $this->message->created_at->toIso8601String(),
                'sender' => $this->message->sender ? [
                    'id' => $this->message->sender->id,
                    'name' => $this->message->sender->name,
                    'profile_image_url' => $this->message->sender->profile_image_url ?? null,
                ] : null,
                'media' => $this->message->media->map(fn ($m) => [
                    'id' => $m->id,
                    'path' => $m->path,
                    'url' => $m->url,
                    'is_sneak' => $m->is_sneak,
                    'viewed_at' => $m->viewed_at?->toIso8601String(),
                ])->toArray(),
            ],
        ];
    }
}
