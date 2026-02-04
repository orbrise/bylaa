<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionFeature extends Model
{
    protected $fillable = [
        'subscription_id',
        'title',
        'fav_ico',
        'sort_order',
        'limit_key',
        'limit_value',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'limit_value' => 'integer',
    ];

    /**
     * Get the subscription that owns this feature.
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
