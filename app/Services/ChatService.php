<?php

namespace App\Services;

use App\Events\ChatMessagesRead;
use App\Models\ChatMessage;
use App\Models\ChatMessageMedia;
use App\Models\Conversation;
use App\Models\User;
use App\Notifications\ChatMessageReceivedNotification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ChatService
{
    public function getOrCreateConversation(int $userId1, int $userId2, ?int $adId = null): Conversation
    {
        $conversation = Conversation::findOrCreateBetween($userId1, $userId2, $adId);

        foreach ([$conversation->user1_id, $conversation->user2_id] as $uid) {
            $conversation->participants()->syncWithoutDetaching([
                $uid => ['is_starred' => false, 'is_archived' => false, 'is_deleted' => false],
            ]);
        }

        return $conversation;
    }

    /** @return LengthAwarePaginator<Conversation> */
    public function listConversations(User $user, ?string $filter = null, int $perPage = 20): LengthAwarePaginator
    {
        $filter = $filter !== null ? (string) $filter : null;
        $userId = (int) $user->id;

        $query = Conversation::query()
            ->where(function ($q) use ($userId) {
                $q->where('user1_id', $userId)->orWhere('user2_id', $userId);
            })
            ->with(['user1', 'user2', 'ad'])
            ->withCount(['messages'])
            ->orderByDesc('last_message_at');

        if ($filter === 'deleted') {
            $query->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('conversation_user.is_deleted', true);
            });
        } elseif ($filter === 'starred') {
            $query->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('conversation_user.is_deleted', false)->where('conversation_user.is_starred', true);
            });
        } elseif ($filter === 'archived') {
            $query->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('conversation_user.is_deleted', false)->where('conversation_user.is_archived', true);
            });
        } else {
            $query->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('conversation_user.is_deleted', false)->where('conversation_user.is_archived', false);
            });
        }

        return $query->paginate($perPage);
    }

    public function getConversation(int $conversationId, User $user): ?Conversation
    {
        $userId = (int) $user->id;
        $conversation = Conversation::with(['user1', 'user2', 'ad'])
            ->where('id', $conversationId)
            ->where(function ($q) use ($userId) {
                $q->where('user1_id', $userId)->orWhere('user2_id', $userId);
            })
            ->first();

        if (! $conversation) {
            return null;
        }

        $conversation->setRelation('messages', $conversation->messages()->with(['sender', 'media'])->orderByDesc('created_at')->limit(50)->get()->reverse()->values());

        return $conversation;
    }

    /** @return Collection<int, ChatMessage> */
    public function getMessages(Conversation $conversation, User $user, ?int $beforeId = null, int $limit = 30): Collection
    {
        if (! $this->userInConversation($conversation, $user)) {
            return collect();
        }

        $query = $conversation->messages()->with(['sender', 'media'])->orderByDesc('created_at');

        if ($beforeId) {
            $query->where('id', '<', $beforeId);
        }

        return $query->limit($limit)->get()->reverse()->values();
    }

    public function sendTextMessage(Conversation $conversation, User $sender, string $body): ChatMessage
    {
        return $this->sendMessage($conversation, $sender, ChatMessage::TYPE_TEXT, $body, []);
    }

    public function sendMessage(Conversation $conversation, User $sender, string $type, ?string $body = null, array $mediaFiles = []): ChatMessage
    {
        if (! $this->userInConversation($conversation, $sender)) {
            throw new \InvalidArgumentException('User is not a participant of this conversation.');
        }

        return DB::transaction(function () use ($conversation, $sender, $type, $body, $mediaFiles) {
            $message = ChatMessage::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $sender->id,
                'body' => $body,
                'type' => $type,
            ]);

            foreach ($mediaFiles as $item) {
                if ($item instanceof UploadedFile) {
                    $path = app(ImageUploadService::class)->upload($item, 'chat/'.$conversation->id, 'public', null, true, \App\Helpers\MediaSettingsHelper::getTargetMaxBytes('general'), \App\Helpers\MediaSettingsHelper::getMaxWidth('general'), \App\Helpers\MediaSettingsHelper::getMaxHeight('general'), 'webp');
                    ChatMessageMedia::create([
                        'chat_message_id' => $message->id,
                        'path' => $path,
                        'disk' => 'public',
                        'is_sneak' => (string) $type === (string) ChatMessage::TYPE_SNEAK_IMAGE,
                    ]);
                } elseif (is_array($item) && isset($item['path'])) {
                    ChatMessageMedia::create([
                        'chat_message_id' => $message->id,
                        'path' => $item['path'],
                        'disk' => $item['disk'] ?? 'public',
                        'is_sneak' => (bool) ($item['is_sneak'] ?? false),
                    ]);
                }
            }

            $conversation->update(['last_message_at' => $message->created_at]);

            $message->load(['sender', 'media', 'conversation.ad']);

            $recipient = $conversation->otherParticipant($sender);
            $recipient->notify(new ChatMessageReceivedNotification($message));

            return $message;
        });
    }

    public function markSneakViewed(int $mediaId, User $viewer): bool
    {
        $media = ChatMessageMedia::where('id', $mediaId)->where('is_sneak', true)->first();
        if (! $media || $media->viewed_at) {
            return false;
        }
        $message = $media->chatMessage;
        $conversation = $message->conversation;
        if (! $this->userInConversation($conversation, $viewer) || (int) $message->sender_id === (int) $viewer->id) {
            return false;
        }
        $media->update(['viewed_at' => now()]);

        return true;
    }

    public function markAsRead(Conversation $conversation, User $user): void
    {
        $userId = (int) $user->id;
        $query = $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at');
        $messageIds = $query->pluck('id')->all();
        $readAt = now();

        $query->update(['read_at' => $readAt]);
        $conversation->participants()->updateExistingPivot($userId, ['last_read_at' => $readAt]);

        if (!empty($messageIds)) {
            event(new ChatMessagesRead($conversation, $messageIds, $readAt));
        }
    }

    public function toggleStarred(Conversation $conversation, User $user): bool
    {
        if (! $this->userInConversation($conversation, $user)) {
            return false;
        }
        $userId = (int) $user->id;
        $pivot = $conversation->participants()->where('user_id', $userId)->first();
        if (! $pivot) {
            $conversation->participants()->attach($userId, ['is_starred' => true]);

            return true;
        }
        $newVal = ! $pivot->pivot->is_starred;
        $conversation->participants()->updateExistingPivot($userId, ['is_starred' => $newVal]);

        return $newVal;
    }

    public function toggleArchived(Conversation $conversation, User $user): bool
    {
        if (! $this->userInConversation($conversation, $user)) {
            return false;
        }
        $userId = (int) $user->id;
        $pivot = $conversation->participants()->where('user_id', $userId)->first();
        $newVal = ! ($pivot?->pivot->is_archived ?? false);
        $conversation->participants()->syncWithoutDetaching([$userId => ['is_archived' => $newVal]]);

        return $newVal;
    }

    public function toggleDeleted(Conversation $conversation, User $user): bool
    {
        if (! $this->userInConversation($conversation, $user)) {
            return false;
        }
        $userId = (int) $user->id;
        $pivot = $conversation->participants()->where('user_id', $userId)->first();
        $newVal = ! ($pivot?->pivot->is_deleted ?? false);
        $conversation->participants()->syncWithoutDetaching([$userId => ['is_deleted' => $newVal]]);

        return $newVal;
    }

    /** @return LengthAwarePaginator<array{id: int, url: string, is_sneak: bool, viewed_at: ?string, conversation_id: int, created_at: string}> */
    public function getAllMediaForUser(User $user, ?int $conversationId = null, int $perPage = 24): LengthAwarePaginator
    {
        $userId = (int) $user->id;
        $conversationIds = Conversation::query()
            ->where(function ($q) use ($userId) {
                $q->where('user1_id', $userId)->orWhere('user2_id', $userId);
            })
            ->whereHas('participants', function ($q) use ($userId) {
                $q->where('user_id', $userId)->where('conversation_user.is_deleted', false);
            })
            ->pluck('id');

        $query = ChatMessageMedia::query()
            ->where('is_sneak', false)
            ->whereHas('chatMessage', function ($q) use ($conversationIds, $conversationId) {
                $q->whereIn('conversation_id', $conversationIds);
                if ($conversationId !== null) {
                    $q->where('conversation_id', (int) $conversationId);
                }
            })
            ->with('chatMessage.conversation')
            ->orderByDesc('created_at');

        $paginator = $query->paginate($perPage);
        $items = $paginator->getCollection()->map(function (ChatMessageMedia $m) {
            return [
                'id' => $m->id,
                'url' => $m->url,
                'is_sneak' => $m->is_sneak,
                'viewed_at' => $m->viewed_at?->toIso8601String(),
                'conversation_id' => $m->chatMessage->conversation_id,
                'created_at' => $m->created_at->toIso8601String(),
            ];
        });

        return new \Illuminate\Pagination\LengthAwarePaginator($items, $paginator->total(), $paginator->perPage(), $paginator->currentPage());
    }

    public function getConversationMedia(Conversation $conversation, User $user, int $perPage = 24): LengthAwarePaginator
    {
        if (! $this->userInConversation($conversation, $user)) {
            return new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        return ChatMessageMedia::query()
            ->where('is_sneak', false)
            ->whereHas('chatMessage', fn ($q) => $q->where('conversation_id', $conversation->id))
            ->with('chatMessage')
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public function userInConversation(Conversation $conversation, User $user): bool
    {
        return (int) $conversation->user1_id === (int) $user->id || (int) $conversation->user2_id === (int) $user->id;
    }
}
