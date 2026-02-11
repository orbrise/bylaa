<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdContactMessage extends Model
{
    protected $fillable = [
        'ad_id',
        'seller_id',
        'sender_user_id',
        'sender_email',
        'sender_name',
        'message',
        'notify',
    ];

    protected function casts(): array
    {
        return [
            'notify' => 'boolean',
        ];
    }

    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class);
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }
}
