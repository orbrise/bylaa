<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdAttribute extends Model
{
    protected $fillable = [
        'ad_id',
        'category_attribute_id',
        'value',
        'value_text',
        'value_number',
        'value_date',
        'value_boolean',
    ];

    protected $casts = [
        'value_number' => 'decimal:2',
        'value_date' => 'date',
        'value_boolean' => 'boolean',
    ];

    /**
     * Get the ad that owns this attribute value.
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    /**
     * Get the category attribute definition.
     */
    public function categoryAttribute(): BelongsTo
    {
        return $this->belongsTo(CategoryAttribute::class);
    }

    /**
     * Get the display value based on attribute type.
     */
    public function getDisplayValueAttribute(): mixed
    {
        if (!$this->categoryAttribute) {
            return $this->value_text ?? $this->value;
        }

        return match ($this->categoryAttribute->type) {
            'number' => $this->value_number,
            'date' => $this->value_date,
            'boolean', 'checkbox' => $this->value_boolean,
            default => $this->value_text ?? $this->value,
        };
    }

    /**
     * Scope to filter by category attribute slug.
     */
    public function scopeForSlug($query, string $slug)
    {
        return $query->whereHas('categoryAttribute', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    /**
     * Scope to filter by category attribute type.
     */
    public function scopeForType($query, string $type)
    {
        return $query->whereHas('categoryAttribute', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }
}
