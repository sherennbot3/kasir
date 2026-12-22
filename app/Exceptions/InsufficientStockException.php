<?php

namespace App\Exceptions;

use App\Models\Product;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(public readonly Product $product, float $requested)
    {
        $left = rtrim(rtrim(number_format((float) $product->stock, 3, ',', '.'), '0'), ',');

        parent::__construct("Stok \"{$product->name}\" tidak cukup (tersisa {$left}, diminta " .
            rtrim(rtrim(number_format($requested, 3, ',', '.'), '0'), ',') . ').');
    }
}
