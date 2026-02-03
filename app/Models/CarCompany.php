<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarCompany extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sort_order',
        'status',
        'is_popular',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function carModels()
    {
        return $this->hasMany(CarModel::class);
    }
}
