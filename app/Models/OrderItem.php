<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public const TYPE_AD_PACKAGE_BATCH = 'ad_package_batch';
    public const TYPE_AD_PACKAGE_SELECTION = 'ad_package_selection';
    public const TYPE_SUBSCRIPTION = 'subscription';

    protected $fillable = [
        'order_id',
        'type',
        'ad_id',
        'selection',
        'ad_package_batch_id',
        'subscription_id',
        'title',
        'price',
        'currency',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'selection' => 'array',
    ];

    /**
     * Get the order that owns the item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the ad (for ad_package_selection items before persist).
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    /**
     * Get the subscription (for subscription items).
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }
}
