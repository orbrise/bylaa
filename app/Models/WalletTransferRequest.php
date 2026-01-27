<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransferRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'payment_method',
        'slip_image',
        'reference_text',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => 'integer',
        'status' => 'integer',
    ];

    const STATUS_PENDING = 0;
    const STATUS_ACCEPTED = 1;
    const STATUS_REJECTED = 2;

    const TYPE_TOPUP = 1;

    /**
     * Get the wallet that owns the transfer request.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }
}
