<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    protected $fillable = [
        'country_id',
        'state_id',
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
}
