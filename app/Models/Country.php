<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    protected $fillable = [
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
     * Get all states for this country.
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class)->orderBy('sort_order');
    }

    /**
     * Get all cities for this country.
     */
    public function cities(): HasMany
    {
        return $this->hasMany(City::class)->orderBy('sort_order');
    }

    /**
     * Get top states for this country.
     */
    public function topStates(): HasMany
    {
        return $this->states()->where('is_top', true);
    }

    /**
     * Get top cities for this country.
     */
    public function topCities(): HasMany
    {
        return $this->cities()->where('is_top', true);
    }
}
