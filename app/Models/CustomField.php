<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomField extends Model
{
    protected $table = 'custom_fields';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'icon',
        'type',
        'select_option_style',
        'options',
        'validation_rules',
        'help_text',
        'is_required',
        'is_searchable',
        'is_filterable',
        'is_highlighted',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'validation_rules' => 'array',
        'is_required' => 'boolean',
        'is_searchable' => 'boolean',
        'is_filterable' => 'boolean',
        'is_highlighted' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the category that owns this custom field.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all ad custom field values for this custom field.
     */
    public function adCustomFields(): HasMany
    {
        return $this->hasMany(AdCustomField::class);
    }

    /**
     * Scope to get only active custom fields.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only searchable custom fields.
     */
    public function scopeSearchable($query)
    {
        return $query->where('is_searchable', true);
    }

    /**
     * Scope to get only filterable custom fields.
     */
    public function scopeFilterable($query)
    {
        return $query->where('is_filterable', true);
    }
}

