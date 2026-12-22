<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameItem extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'stock_opname_id', 'product_id', 'system_stock', 'physical_stock', 'difference',
    ];

    protected function casts(): array
    {
        return [
            'system_stock'   => 'float',
            'physical_stock' => 'float',
            'difference'     => 'float',
        ];
    }

    public function stockOpname(): BelongsTo
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }
}
