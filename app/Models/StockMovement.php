<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use LogicException;

/**
 * Riwayat stok. Hanya boleh ditambah, tidak boleh diubah atau dihapus.
 */
class StockMovement extends Model
{
    public const UPDATED_AT = null; // tabel hanya punya created_at

    public const TYPE_SALE = 'sale';
    public const TYPE_VOID = 'void';
    public const TYPE_STOCK_IN = 'stock_in';
    public const TYPE_OPNAME = 'opname';

    public const TYPES = [
        'sale'     => 'Penjualan',
        'void'     => 'Pembatalan penjualan',
        'stock_in' => 'Stok masuk',
        'opname'   => 'Stok opname',
    ];

    protected $fillable = [
        'product_id', 'type', 'qty_change', 'stock_after',
        'reference_type', 'reference_id', 'note', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'qty_change'  => 'float',
            'stock_after' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Riwayat stok tidak boleh diubah.');
        });

        static::deleting(function () {
            throw new LogicException('Riwayat stok tidak boleh dihapus.');
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
