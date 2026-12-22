<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StockCardController extends Controller
{
    public function __invoke(Request $request, Product $product): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date'],
            'type' => ['nullable', Rule::in(array_keys(StockMovement::TYPES))],
        ]);

        $movements = $product->movements()
            ->with(['user', 'reference'])
            ->when($request->string('type')->toString(), fn ($q, $type) => $q->where('type', $type))
            ->when($request->date('from'), fn ($q, $date) => $q->where('created_at', '>=', $date->startOfDay()))
            ->when($request->date('to'), fn ($q, $date) => $q->where('created_at', '<=', $date->endOfDay()))
            ->latest('created_at')
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        $product->load('unit', 'category');

        return view('admin.products.stock-card', compact('product', 'movements'));
    }
}
