<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionModuleOrder extends Model
{
    protected $table = 'permission_module_orders';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'module_key',
        'sort_order',
    ];
}
