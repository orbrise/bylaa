<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'country_id',
        'state_id',
        'name',
        'iso_code',
        'slug',
        'is_top',
        'is_popular',
        'sort_order',
    ];

    protected $casts = [
        'is_top' => 'boolean',
        'is_popular' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the country that owns this city.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the state that owns this city.
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Get all areas for this city.
     */
    public function areas(): HasMany
    {
        return $this->hasMany(CityArea::class)->orderBy('sort_order');
    }

    /**
     * Get popular areas for this city.
     */
    public function popularAreas(): HasMany
    {
        return $this->areas()->where('is_popular', true);
    }
}
