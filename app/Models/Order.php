<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_number', 'user_id', 'cashier_id',
        'total_amount', 'total_profit', 'payment_method', 'payment_status',
        'xendit_invoice_id', 'xendit_invoice_url',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'total_profit' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(ProductReturn::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
