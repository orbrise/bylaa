<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogMenuItem extends Model
{
    /**
     * @param  \Illuminate\Database\Eloquent\Builder<static>  $query
     * @return \Illuminate\Database\Eloquent\Builder<static>
     */
    public function scopeOrderedForNav($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    protected $fillable = [
        'title',
        'link',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
