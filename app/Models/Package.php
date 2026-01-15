<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Package extends Model
{
    protected $fillable = [
        'name',
        'short_name',
        'ribbon',
        'show_badge',
        'price',
        'currency',
        'promotion_time',
        'pictures_limit',
        'publication_duration',
        'facebook_ads_duration',
        'google_ads_duration',
        'twitter_ads_duration',
        'linkedin_ads_duration',
        'description',
        'position',
        'recommended',
        'active',
    ];

    protected $casts = [
        'show_badge' => 'boolean',
        'price' => 'decimal:2',
        'promotion_time' => 'integer',
        'pictures_limit' => 'integer',
        'publication_duration' => 'integer',
        'facebook_ads_duration' => 'integer',
        'google_ads_duration' => 'integer',
        'twitter_ads_duration' => 'integer',
        'linkedin_ads_duration' => 'integer',
        'position' => 'integer',
        'recommended' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * Get all ads that have this package.
     */
    public function ads(): BelongsToMany
    {
        return $this->belongsToMany(Ad::class, 'ad_package')
            ->withPivot('starts_at', 'expires_at')
            ->withTimestamps();
    }

    /**
     * Scope a query to only include active packages.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope a query to only include recommended packages.
     */
    public function scopeRecommended($query)
    {
        return $query->where('recommended', true);
    }

    /**
     * Scope a query to order by position (highest first).
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position', 'desc');
    }

    /**
     * Check if this is a free/basic package (price is 0).
     */
    public function isFree(): bool
    {
        return $this->price == 0.00;
    }

    /**
     * Check if social media ads are enabled for a platform.
     */
    public function hasSocialMediaAds(string $platform): bool
    {
        $field = strtolower($platform) . '_ads_duration';
        return isset($this->$field) && $this->$field > 0;
    }

    /**
     * Get formatted price with currency.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2) . ' ' . $this->currency;
    }
}
