<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Content extends Model
{
    protected $table = 'category_contents';

    protected $fillable = [
        'title',
        'description',
        'keywords',
        'content',
        'tags',
        'category_id',
        'subcategory_id',
        'city_id',
        'state_id',
        'country_id',
        'is_default',
        'is_specific_to_page',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_specific_to_page' => 'boolean',
        'category_id' => 'integer',
        'subcategory_id' => 'integer',
        'city_id' => 'integer',
        'state_id' => 'integer',
        'country_id' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
