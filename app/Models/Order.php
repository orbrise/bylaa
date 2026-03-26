<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const ORDER_STATUS_PENDING = 0;
    public const ORDER_STATUS_COMPLETE = 1;

    public const PAYMENT_STATUS_PENDING = 0;
    public const PAYMENT_STATUS_COMPLETE = 1;

    public const PAYMENT_METHOD_WALLET = 'wallet';
    public const PAYMENT_METHOD_CARD = 'card';

    protected $fillable = [
        'user_id',
        'user_address_id',
        'contact_email',
        'contact_phone',
        'payment_method',
        'subtotal',
        'discount',
        'total',
        'currency',
        'order_status',
        'payment_status',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'order_status' => 'integer',
        'payment_status' => 'integer',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the billing/shipping address.
     */
    public function userAddress(): BelongsTo
    {
        return $this->belongsTo(UserAddress::class, 'user_address_id');
    }

    /**
     * Get the order items.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the order payments.
     */
    public function orderPayments(): HasMany
    {
        return $this->hasMany(OrderPayment::class);
    }
}
