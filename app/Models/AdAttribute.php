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
        return match ($this->categoryAttribute->type) {
            'number' => $this->value_number,
            'date' => $this->value_date,
            'boolean' => $this->value_boolean,
            default => $this->value_text ?? $this->value,
        };
    }
}
