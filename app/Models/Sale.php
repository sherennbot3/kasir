<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Sale extends Model
{
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_VOID = 'void';

    public const PAYMENT_METHODS = [
        'cash'     => 'Tunai',
        'qris'     => 'QRIS',
        'transfer' => 'Transfer',
    ];

    protected $fillable = [
        'invoice_no', 'user_id', 'subtotal', 'discount', 'total',
        'payment_method', 'paid_amount', 'change_amount', 'status',
        'voided_by', 'voided_at', 'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'      => 'integer',
            'discount'      => 'integer',
            'total'         => 'integer',
            'paid_amount'   => 'integer',
            'change_amount' => 'integer',
            'voided_at'     => 'datetime',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function voidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function movements(): MorphMany
    {
        return $this->morphMany(StockMovement::class, 'reference');
    }

    public function isVoid(): bool
    {
        return $this->status === self::STATUS_VOID;
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }
}
