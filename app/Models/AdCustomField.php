<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdCustomField extends Model
{
    protected $table = 'ad_custom_fields';

    protected $fillable = [
        'ad_id',
        'custom_field_id',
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
     * Get the ad that owns this custom field value.
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    /**
     * Get the custom field definition.
     */
    public function customField(): BelongsTo
    {
        return $this->belongsTo(CustomField::class);
    }

    /**
     * Get the display value based on custom field type.
     */
    public function getDisplayValueAttribute(): mixed
    {
        if (!$this->customField) {
            return $this->value_text ?? $this->value;
        }

        return match ($this->customField->type) {
            'number' => $this->value_number,
            'date' => $this->value_date,
            'boolean', 'checkbox' => $this->value_boolean,
            default => $this->value_text ?? $this->value,
        };
    }

    /**
     * Scope to filter by custom field slug.
     */
    public function scopeForSlug($query, string $slug)
    {
        return $query->whereHas('customField', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    /**
     * Scope to filter by custom field type.
     */
    public function scopeForType($query, string $type)
    {
        return $query->whereHas('customField', function ($q) use ($type) {
            $q->where('type', $type);
        });
    }
}

