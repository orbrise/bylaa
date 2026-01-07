<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $fillable = [
        'country_id',
        'name',
        'iso_code',
        'slug',
        'is_top',
        'sort_order',
    ];

    protected $casts = [
        'is_top' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the country that owns this state.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get all cities for this state.
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class)->orderBy('sort_order');
    }

    /**
     * Get top cities for this state.
     */
    public function topCities(): HasMany
    {
        return $this->cities()->where('is_top', true);
    }
}
