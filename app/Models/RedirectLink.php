<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RedirectLink extends Model
{
    protected $fillable = [
        'link_from',
        'link_to',
        'is_direct',
    ];

    protected $casts = [
        'is_direct' => 'boolean',
    ];
}
