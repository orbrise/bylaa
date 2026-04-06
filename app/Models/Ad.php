<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ad extends Model
{
    /** @use HasFactory<\Database\Factories\AdFactory> */
    use HasFactory;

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
        'country_id',
        'state_id',
        'latitude',
        'longitude',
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
        'latitude' => 'float',
        'longitude' => 'float',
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
     * Get the country of the ad location.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the state of the ad location.
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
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
     * Get all custom fields for the ad.
     */
    public function customFields(): HasMany
    {
        return $this->hasMany(AdCustomField::class);
    }

    /**
     * Get all custom attributes for the ad (deprecated - use customFields).
     *
     * @deprecated Use customFields() instead
     */
    public function attributes(): HasMany
    {
        return $this->customFields();
    }

    /**
     * Get custom field value by custom field slug.
     */
    public function getAttributeValueBySlug(string $slug): mixed
    {
        $adCustomField = $this->customFields()
            ->whereHas('customField', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->first();

        return $adCustomField?->display_value;
    }

    /**
     * Set or update a custom field value by custom field slug.
     *
     * @param  string  $slug  Custom field slug
     * @param  mixed  $value  The value to set
     */
    public function setAttributeValue(string $slug, mixed $value): AdCustomField
    {
        // Get category IDs to check (current category and parent category)
        $categoryIds = [$this->category_id];
        if ($this->category && $this->category->parent_id) {
            $categoryIds[] = $this->category->parent_id;
        }

        // Try to find the custom field in current category first, then parent category
        $customField = CustomField::where('slug', $slug)
            ->whereIn('category_id', $categoryIds)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$this->category_id])
            ->first();

        if (! $customField) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                "CustomField with slug '{$slug}' not found for category ID {$this->category_id}"
            );
        }

        $data = [
            'custom_field_id' => $customField->id,
            'value' => is_array($value) ? json_encode($value) : (string) $value,
        ];

        // Set typed value based on custom field type
        match ($customField->type) {
            'number' => $data['value_number'] = is_numeric($value) ? (float) $value : null,
            'date' => $data['value_date'] = $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : null,
            'boolean', 'checkbox' => $data['value_boolean'] = filter_var($value, FILTER_VALIDATE_BOOLEAN),
            default => $data['value_text'] = (string) $value,
        };

        return $this->customFields()->updateOrCreate(
            ['custom_field_id' => $customField->id],
            $data
        );
    }

    /**
     * Set multiple attribute values at once.
     *
     * @param  array  $attributes  Array of [slug => value] pairs
     */
    public function setAttributeValues(array $attributes): void
    {
        foreach ($attributes as $slug => $value) {
            $this->setAttributeValue($slug, $value);
        }
    }

    /**
     * Get all custom field values as key-value pairs (slug => value).
     */
    public function getAttributeValues(): array
    {
        return $this->customFields()
            ->with('customField')
            ->get()
            ->mapWithKeys(function ($adCustomField) {
                return [$adCustomField->customField->slug => $adCustomField->display_value];
            })
            ->toArray();
    }

    /**
     * Increment the view count.
     */
    public function incrementViews(): void
    {
        $this->increment('views');
    }

    /**
     * Get all users who wishlisted this ad.
     */
    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')
            ->withTimestamps();
    }

    /**
     * Check if a specific user has wishlisted this ad.
     */
    public function isWishlistedBy(?int $userId): bool
    {
        if (! $userId) {
            return false;
        }

        return $this->wishlistedBy()->where('user_id', $userId)->exists();
    }

    /**
     * Get all packages associated with this ad.
     */
    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'ad_package')
            ->withPivot('batch_id', 'package_option_id', 'parent_package_id', 'duration_value', 'duration_type', 'price', 'currency', 'boost_options', 'items_in_list', 'starts_at', 'expires_at')
            ->withTimestamps();
    }

    /**
     * Get the active package for this ad.
     */
    public function activePackage()
    {
        return $this->packages()
            ->where('packages.status', 1)
            ->where(function ($query) {
                $query->whereNull('ad_package.expires_at')
                    ->orWhere('ad_package.expires_at', '>', now());
            })
            ->orderBy('ad_package.created_at', 'desc')
            ->first();
    }

    /**
     * Check if ad has an active package.
     */
    public function hasActivePackage(): bool
    {
        return $this->activePackage() !== null;
    }
}
