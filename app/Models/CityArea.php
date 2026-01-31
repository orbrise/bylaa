<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CityArea extends Model
{
    protected $fillable = [
        'city_id',
        'name',
        'slug',
        'is_popular',
        'sort_order',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the city that owns this area.
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
