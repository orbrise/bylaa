<?php

namespace App\Http\Controllers\Web;

use App\Events\ChatMessageSent;
use App\Events\ConversationListUpdated;
use App\Helpers\MediaSettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function __construct(
        protected ChatService $chatService
    ) {}

    /**
     * Start or get conversation with another user, optionally for an ad (from ad details page).
     */
    public function startConversation(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'ad_id' => 'nullable|integer|exists:ads,id',
        ]);

        $user = Auth::user();
        $otherUserId = (int) $request->user_id;
        $adId = $request->has('ad_id') ? (int) $request->ad_id : null;

        if ($otherUserId === (int) $user->id) {
            return response()->json(['success' => false, 'message' => 'Cannot chat with yourself'], 422);
        }

        $conversation = $this->chatService->getOrCreateConversation((int) $user->id, $otherUserId, $adId);
        if ($conversation->wasRecentlyCreated) {
            event(new ConversationListUpdated($conversation));
        }
        $conversation->load(['user1', 'user2', 'ad']);
        $conversation->setRelation('messages', $conversation->messages()->with(['sender', 'media'])->orderByDesc('created_at')->limit(50)->get()->reverse()->values());

        $other = $conversation->otherParticipant($user);
        $pivot = $conversation->pivotFor($user);

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => (int) $conversation->id,
                'ad_id' => $conversation->ad_id !== null ? (int) $conversation->ad_id : null,
                'ad' => $conversation->ad ? [
                    'id' => (int) $conversation->ad->id,
                    'title' => $conversation->ad->title,
                    'slug' => $conversation->ad->slug,
                ] : null,
                'other_user' => $this->otherUserPayload($other),
                'is_starred' => (bool) ($pivot?->is_starred ?? false),
                'is_archived' => (bool) ($pivot?->is_archived ?? false),
                'messages' => $conversation->messages->map(fn ($m) => $this->formatMessage($m, $user)),
            ],
        ]);
    }

    /**
     * List conversations (for my-account/messages).
     */
    public function index(Request $request): JsonResponse
    {
        $filter = $request->query('filter'); // null, 'starred', 'archived'
        $perPage = (int) $request->query('per_page', 20);
        $paginator = $this->chatService->listConversations(Auth::user(), $filter, $perPage);

        $items = $paginator->getCollection()->map(function (Conversation $c) {
            $user = Auth::user();
            $other = $c->otherParticipant($user);
            $lastMessage = $c->messages()->with('sender')->orderByDesc('created_at')->first();
            $pivot = $c->pivotFor($user);

            return [
                'id' => (int) $c->id,
                'ad_id' => $c->ad_id !== null ? (int) $c->ad_id : null,
                'ad' => $c->ad ? ['id' => (int) $c->ad->id, 'title' => $c->ad->title, 'slug' => $c->ad->slug] : null,
                'other_user' => $this->otherUserPayload($other),
                'last_message' => $lastMessage ? [
                    'id' => (int) $lastMessage->id,
                    'body' => $lastMessage->body,
                    'type' => $lastMessage->type,
                    'sender_id' => (int) $lastMessage->sender_id,
                    'created_at' => $lastMessage->created_at->toIso8601String(),
                ] : null,
                'last_message_at' => $c->last_message_at?->toIso8601String(),
                'is_starred' => $pivot?->is_starred ?? false,
                'is_archived' => $pivot?->is_archived ?? false,
                'is_deleted' => $pivot?->is_deleted ?? false,
                'unread_count' => $c->messages()->where('sender_id', '!=', (int) $user->id)->whereNull('read_at')->count(),
            ];
        });

        return response()->json([
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Get a single conversation with messages.
     */
    public function show(int $id): JsonResponse
    {
        $conversation = $this->chatService->getConversation($id, Auth::user());
        if (! $conversation) {
            return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
        }

        $this->chatService->markAsRead($conversation, Auth::user());
        $other = $conversation->otherParticipant(Auth::user());
        $pivot = $conversation->pivotFor(Auth::user());

        return response()->json([
            'success' => true,
            'conversation' => [
                'id' => (int) $conversation->id,
                'ad_id' => $conversation->ad_id !== null ? (int) $conversation->ad_id : null,
                'ad' => $conversation->ad ? [
                    'id' => (int) $conversation->ad->id,
                    'title' => $conversation->ad->title,
                    'slug' => $conversation->ad->slug,
                ] : null,
                'other_user' => $this->otherUserPayload($other),
                'is_starred' => (bool) ($pivot?->is_starred ?? false),
                'is_archived' => (bool) ($pivot?->is_archived ?? false),
                'is_deleted' => (bool) ($pivot?->is_deleted ?? false),
                'messages' => $conversation->messages->map(fn ($m) => $this->formatMessage($m, Auth::user())),
            ],
        ]);
    }

    /**
     * Load more (older) messages.
     */
    public function messages(Request $request, int $conversationId): JsonResponse
    {
        $conversation = Conversation::find((int) $conversationId);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false], 404);
        }

        $beforeId = $request->query('before_id') !== null && $request->query('before_id') !== '' ? (int) $request->query('before_id') : null;
        $messages = $this->chatService->getMessages($conversation, Auth::user(), $beforeId, 30);

        return response()->json([
            'success' => true,
            'messages' => $messages->map(fn ($m) => $this->formatMessage($m, Auth::user())),
        ]);
    }

    /**
     * Send a text message.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id',
            'body' => 'required|string|max:10000',
        ]);

        $conversation = Conversation::find((int) $request->conversation_id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
        }

        $message = $this->chatService->sendTextMessage($conversation, Auth::user(), (string) $request->body);
        event(new ChatMessageSent($message));
        if ($conversation->messages()->count() === 1) {
            event(new ConversationListUpdated($conversation));
        }

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($message, Auth::user()),
        ]);
    }

    /**
     * Send message with image(s) or sneak image(s).
     */
    public function sendMedia(Request $request): JsonResponse
    {
        $request->validate([
            'conversation_id' => 'required|integer|exists:conversations,id',
            'sneak' => 'boolean',
            'images' => 'required|array',
            'images.*' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:'.MediaSettingsHelper::getMaxSizeKb('general'),
            ],
        ], [
            'images.*.image' => 'Each file must be an image (jpeg, png, webp, or gif).',
            'images.*.max' => 'Each image exceeds the configured max upload size.',
        ]);

        $conversation = Conversation::find((int) $request->conversation_id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
        }

        $type = $request->boolean('sneak') ? \App\Models\ChatMessage::TYPE_SNEAK_IMAGE : \App\Models\ChatMessage::TYPE_IMAGE;
        $files = $request->file('images');
        if (! is_array($files)) {
            $files = $files ? [$files] : [];
        }

        try {
            $message = $this->chatService->sendMessage($conversation, Auth::user(), $type, null, $files);
        } catch (\Throwable $e) {
            Log::error('Chat send-media failed: '.$e->getMessage(), [
                'conversation_id' => $conversation->id,
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image. Please try again.',
            ], 500);
        }

        try {
            event(new ChatMessageSent($message));
            if ($conversation->messages()->count() === 1) {
                event(new ConversationListUpdated($conversation));
            }
        } catch (\Throwable $e) {
            Log::warning('Chat broadcast (send-media) failed: '.$e->getMessage(), [
                'conversation_id' => $conversation->id,
                'message_id' => $message->id,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => $this->formatMessage($message, Auth::user()),
        ]);
    }

    /**
     * Mark a sneak image as viewed.
     */
    public function markSneakViewed(Request $request): JsonResponse
    {
        $request->validate(['media_id' => 'required|integer']);

        $ok = $this->chatService->markSneakViewed((int) $request->media_id, Auth::user());

        return response()->json(['success' => $ok]);
    }

    /**
     * Toggle starred (favourite).
     */
    public function toggleStarred(int $id): JsonResponse
    {
        $conversation = Conversation::find((int) $id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false], 404);
        }
        $isStarred = $this->chatService->toggleStarred($conversation, Auth::user());

        return response()->json(['success' => true, 'is_starred' => $isStarred]);
    }

    /**
     * Toggle archived.
     */
    public function toggleArchived(int $id): JsonResponse
    {
        $conversation = Conversation::find((int) $id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false], 404);
        }
        $isArchived = $this->chatService->toggleArchived($conversation, Auth::user());

        return response()->json(['success' => true, 'is_archived' => $isArchived]);
    }

    /**
     * Toggle deleted (move conversation to trash / restore).
     */
    public function toggleDeleted(int $id): JsonResponse
    {
        $conversation = Conversation::find((int) $id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false], 404);
        }
        $isDeleted = $this->chatService->toggleDeleted($conversation, Auth::user());

        return response()->json(['success' => true, 'is_deleted' => $isDeleted]);
    }

    /**
     * Get all media from all conversations (shared or received).
     */
    public function allMedia(Request $request): JsonResponse
    {
        $conversationId = $request->query('conversation_id') ? (int) $request->query('conversation_id') : null;
        $perPage = (int) $request->query('per_page', 24);
        $paginator = $this->chatService->getAllMediaForUser(Auth::user(), $conversationId, $perPage);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Get media gallery for a conversation.
     */
    public function media(Request $request, int $id): JsonResponse
    {
        $conversation = Conversation::find((int) $id);
        if (! $conversation || ! $this->chatService->userInConversation($conversation, Auth::user())) {
            return response()->json(['success' => false], 404);
        }

        $perPage = (int) $request->query('per_page', 24);
        $paginator = $this->chatService->getConversationMedia($conversation, Auth::user(), $perPage);

        $items = $paginator->getCollection()->map(fn ($m) => [
            'id' => (int) $m->id,
            'url' => $m->url,
            'path' => $m->path,
            'is_sneak' => (bool) $m->is_sneak,
            'viewed_at' => $m->viewed_at?->toIso8601String(),
            'created_at' => $m->created_at->toIso8601String(),
        ]);

        return response()->json([
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * @return array{id: int, name: string, profile_image_url: string|null, is_online: bool}
     */
    private function otherUserPayload(User $other): array
    {
        return [
            'id' => (int) $other->id,
            'name' => $other->name,
            'profile_image_url' => $this->resolveProfileImageUrl($other),
            'is_online' => $other->isOnline(),
        ];
    }

    private function resolveProfileImageUrl(User $user): string
    {
        $fallbackUrl = asset('assets/web/images/avatar_self.jpg');
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            return $user->profile_image_url ?: $fallbackUrl;
        }

        return $fallbackUrl;
    }

    private function formatMessage($m, $viewer = null): array
    {
        $viewer = $viewer ?? Auth::user();
        $sender = $m->relationLoaded('sender') ? $m->sender : $m->sender()->first();
        $isRecipient = $viewer && (int) $m->sender_id !== (int) $viewer->id;

        return [
            'id' => (int) $m->id,
            'conversation_id' => (int) $m->conversation_id,
            'sender_id' => (int) $m->sender_id,
            'body' => $m->body,
            'type' => (string) $m->type,
            'read_at' => $m->read_at?->toIso8601String(),
            'created_at' => $m->created_at->toIso8601String(),
            'sender' => $sender ? [
                'id' => (int) $sender->id,
                'name' => $sender->name,
                'profile_image_url' => $this->resolveProfileImageUrl($sender),
            ] : null,
            'media' => ($m->relationLoaded('media') ? $m->media : $m->media()->get())->map(function ($media) use ($isRecipient) {
                $hideUrl = $isRecipient && $media->is_sneak && $media->viewed_at !== null;

                return [
                    'id' => (int) $media->id,
                    'path' => $hideUrl ? null : $media->path,
                    'url' => $hideUrl ? null : $media->url,
                    'is_sneak' => (bool) $media->is_sneak,
                    'viewed_at' => $media->viewed_at?->toIso8601String(),
                ];
            })->toArray(),
        ];
    }
}
