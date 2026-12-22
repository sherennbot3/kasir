<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $products = Product::active()
            ->with('unit')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => [
                'id'          => $p->id,
                'name'        => $p->name,
                'barcode'     => $p->barcode,
                'price'       => $p->selling_price,
                'stock'       => $p->stock,
                'unit'        => $p->unit->name,
                'image'       => $p->image_url,
                'category_id' => $p->category_id,
            ])
            ->values();

        $categories = Category::whereHas('products', fn ($q) => $q->active())
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('kasir.index', compact('products', 'categories'));
    }
}
