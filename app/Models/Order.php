<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const AWAITING = 'awaiting_payment';
    public const CONFIRMED = 'confirmed';
    public const CANCELLED = 'cancelled';
    public const DINE_IN_LIMIT_CENTS = 3_000_000;
    public const DINE_IN_LIMIT_MINUTES = 60;

    protected $fillable = [
        'number', 'checkout_key', 'access_hash', 'meja_id', 'table_code',
        'customer_name', 'customer_phone', 'customer_email', 'type', 'note', 'status',
        'subtotal_cents', 'discount_cents', 'tax_bps', 'tax_cents', 'rounding_cents', 'total_cents', 'dine_in_deadline_at',
    ];

    protected $hidden = ['access_hash', 'checkout_key', 'customer_name', 'customer_phone', 'customer_email'];

    protected $casts = ['dine_in_deadline_at' => 'immutable_datetime', 'dine_in_closed_at' => 'immutable_datetime'];

    public static function hasDineInLimit(string $type, int $total): bool
    {
        return $type === 'dine-in' && $total < self::DINE_IN_LIMIT_CENTS;
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(Meja::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
