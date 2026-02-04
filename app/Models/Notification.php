<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $table = 'admin_notifications';

    protected $fillable = [
        'title',
        'message',
        'type',
        'channels',
        'target_audience',
        'target_user_ids',
        'is_published',
        'scheduled_at',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'target_user_ids' => 'array',
        'channels' => 'array',
        'is_published' => 'boolean',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /**
     * Get the admin user who created this notification.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    /**
     * Scope for published notifications.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                  ->orWhere('scheduled_at', '<=', now());
            });
    }

    /**
     * Scope for scheduled notifications.
     */
    public function scopeScheduled($query)
    {
        return $query->where('is_published', true)
            ->where('scheduled_at', '>', now());
    }
}
