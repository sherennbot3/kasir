<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sale_id', 'product_id', 'product_name', 'qty',
        'price', 'cost_price', 'discount', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'qty'        => 'float',
            'price'      => 'integer',
            'cost_price' => 'integer',
            'discount'   => 'integer',
            'subtotal'   => 'integer',
        ];
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    // withTrashed: produk yang sudah dihapus tetap terbaca di riwayat transaksi
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
