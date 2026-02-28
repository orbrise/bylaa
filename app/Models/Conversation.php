<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conversation extends Model
{
    protected $fillable = [
        'user1_id',
        'user2_id',
        'ad_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function user1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user1_id');
    }

    public function user2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user2_id');
    }

    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class)->orderBy('created_at');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_user')
            ->withPivot(['is_starred', 'is_archived', 'is_deleted', 'last_read_at'])
            ->withTimestamps();
    }

    public function pivotFor(User $user): ?\Illuminate\Database\Eloquent\Relations\Pivot
    {
        return $this->participants()->where('user_id', (int) $user->id)->first()?->pivot;
    }

    /** Get the other participant (not the given user). */
    public function otherParticipant(User $user): User
    {
        return (int) $this->user1_id === (int) $user->id ? $this->user2 : $this->user1;
    }

    /** Find or create a conversation between two users, optionally for an ad. */
    public static function findOrCreateBetween(int $userId1, int $userId2, ?int $adId = null): self
    {
        $u1 = min($userId1, $userId2);
        $u2 = max($userId1, $userId2);

        return self::firstOrCreate(
            [
                'user1_id' => $u1,
                'user2_id' => $u2,
                'ad_id' => $adId,
            ],
            []
        );
    }
}
