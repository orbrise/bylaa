<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ad extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'condition',
        'phone_number',
        'website',
        'address',
        'city',
        'postal_code',
        'can_ship',
        'shipping_cost',
        'status',
        'views',
        'featured',
        'expires_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'can_ship' => 'boolean',
        'featured' => 'boolean',
        'views' => 'integer',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the user that owns the ad.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the ad.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all images for the ad.
     */
    public function images(): HasMany
    {
        return $this->hasMany(AdImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary image.
     */
    public function primaryImage(): HasMany
    {
        return $this->hasMany(AdImage::class)->where('is_primary', true);
    }

    /**
     * Scope a query to only include active ads.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include featured ads.
     */
    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    /**
     * Get all custom attributes for the ad.
     */
    public function attributes(): HasMany
    {
        return $this->hasMany(AdAttribute::class);
    }

    /**
     * Get attribute value by category attribute slug.
     */
    public function getAttributeValue(string $slug): mixed
    {
        $adAttribute = $this->attributes()
            ->whereHas('categoryAttribute', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->first();

        return $adAttribute?->display_value;
    }

    /**
     * Increment the view count.
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }
}
