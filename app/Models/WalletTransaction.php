<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'wallet_id',
        'amount',
        'debit',
        'credit',
        'type',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'type' => 'integer',
        'status' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Transaction types
    const TYPE_GENERAL = 0;
    const TYPE_TOPUP = 1;
    const TYPE_TRANSFER = 2;
    const TYPE_WITHDRAW = 3;

    const TYPE_PURCHASE = 4;

    // Transaction statuses
    const STATUS_PENDING = 0;
    const STATUS_COMPLETED = 1;
    const STATUS_REJECTED = 2;

    /**
     * Get the wallet that owns this transaction.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * Get type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            self::TYPE_GENERAL => 'General',
            self::TYPE_TOPUP => 'Topup',
            self::TYPE_TRANSFER => 'Transfer',
            self::TYPE_WITHDRAW => 'Withdraw',
            self::TYPE_PURCHASE => 'Purchase',
            default => 'Unknown',
        };
    }

    /**
     * Get status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Unknown',
        };
    }
}

