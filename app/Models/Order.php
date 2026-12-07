<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'shipping_cost',
        'total_amount',
        'shipping_address',
        'shipping_lat',
        'shipping_lng',
        'shipping_gmaps_url',
        'shipping_method',
        'payment_type',
        'status',
        'snap_token',
        'payment_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function trackings(): HasMany
    {
        return $this->hasMany(OrderTracking::class)->latest();
    }

    public function refund(): HasOne
    {
        return $this->hasOne(OrderRefund::class);
    }
}
