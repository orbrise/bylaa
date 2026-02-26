<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ChatMessageMedia extends Model
{
    protected $fillable = [
        'chat_message_id',
        'path',
        'disk',
        'is_sneak',
        'viewed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sneak' => 'boolean',
            'viewed_at' => 'datetime',
        ];
    }

    public function chatMessage(): BelongsTo
    {
        return $this->belongsTo(ChatMessage::class);
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk($this->disk)->url($this->path);
    }

    public function wasViewed(): bool
    {
        return $this->is_sneak && $this->viewed_at !== null;
    }
}
