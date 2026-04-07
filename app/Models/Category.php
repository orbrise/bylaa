<?php

namespace App\Models;

use App\Services\CacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Clear public category tree + header caches (after create/update/delete or bulk admin changes).
     */
    public static function forgetPublicListCaches(): void
    {
        app(CacheService::class)->forgetCategoryCaches();
    }

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'thumb_image',
        'color',
        'parent_id',
        'level',
        'sort_order',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'level' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Get the parent category.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Get the child categories.
     */
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * Get all ads in this category.
     */
    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    /**
     * Get all custom fields defined for this category.
     */
    public function customFields(): HasMany
    {
        return $this->hasMany(CustomField::class)->orderBy('sort_order');
    }

    /**
     * Get active custom fields for this category.
     */
    public function activeCustomFields(): HasMany
    {
        return $this->customFields()->where('is_active', true);
    }

    /**
     * Get all attributes defined for this category (deprecated - use customFields).
     *
     * @deprecated Use customFields() instead
     */
    public function attributes(): HasMany
    {
        return $this->customFields();
    }

    /**
     * Get active attributes for this category (deprecated - use activeCustomFields).
     *
     * @deprecated Use activeCustomFields() instead
     */
    public function activeAttributes(): HasMany
    {
        return $this->activeCustomFields();
    }

    /**
     * Get active child categories.
     */
    public function activeChildren(): HasMany
    {
        return $this->children()->where('is_active', true);
    }

    /**
     * Check if category is a leaf node (has no children).
     */
    public function isLeaf(): bool
    {
        return $this->children()->count() === 0;
    }

    /**
     * Get the full category path (breadcrumb).
     */
    public function getPathAttribute(): array
    {
        $path = [];
        $category = $this;

        while ($category) {
            array_unshift($path, $category);
            $category = $category->parent;
        }

        return $path;
    }
}
