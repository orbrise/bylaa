<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration_type',
        'duration_value',
        'price',
        'status',
    ];

    protected $casts = [
        'duration_value' => 'integer',
        'price' => 'decimal:2',
    ];

    /**
     * Get the features for this subscription.
     */
    public function features(): HasMany
    {
        return $this->hasMany(SubscriptionFeature::class)->orderBy('sort_order');
    }

    /**
     * Get the user subscriptions for this subscription package.
     */
    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Check if subscription is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        $value = $this->duration_value;
        $type = $this->duration_type;
        
        return $value . ' ' . str($type)->plural($value);
    }
}
