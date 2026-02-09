<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{
    public const TYPE_DOMAIN = 'domain';
    public const TYPE_EMAIL = 'email';
    public const TYPE_PHONE = 'phone';
    public const TYPE_IP = 'ip';
    public const TYPE_WORD = 'word';

    protected $fillable = [
        'type',
        'entry',
    ];

    /**
     * All allowed types for validation and dropdowns.
     */
    public static function types(): array
    {
        return [
            self::TYPE_DOMAIN => 'Domain',
            self::TYPE_EMAIL => 'Email',
            self::TYPE_PHONE => 'Phone',
            self::TYPE_IP => 'IP',
            self::TYPE_WORD => 'Word',
        ];
    }
}
