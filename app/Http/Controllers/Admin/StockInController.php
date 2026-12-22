<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockInRequest;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockInController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date'],
        ]);

        $stockIns = StockIn::query()
            ->with('user')
            ->withCount('items')
            ->withSum('items as total_amount', 'subtotal')
            ->when($request->string('q')->toString(), function ($query, $term) {
                $query->where(function ($w) use ($term) {
                    $w->where('reference_no', 'like', "%{$term}%")
                      ->orWhere('supplier_name', 'like', "%{$term}%");
                });
            })
            ->when($request->date('from'), fn ($query, $date) => $query->where('received_at', '>=', $date->startOfDay()))
            ->when($request->date('to'), fn ($query, $date) => $query->where('received_at', '<=', $date->endOfDay()))
            ->latest('received_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.stock-ins.index', compact('stockIns'));
    }

    public function create(): View
    {
        $products = Product::with('unit')->orderBy('name')->get()->map(fn (Product $p) => [
            'id'         => $p->id,
            'name'       => $p->name,
            'barcode'    => $p->barcode,
            'unit'       => $p->unit->name,
            'cost_price' => $p->cost_price,
            'stock'      => $p->stock,
        ])->values();

        // Isi ulang baris produk jika form sebelumnya gagal validasi
        $initialItems = collect(old('items', []))
            ->filter(fn ($item) => is_array($item))
            ->map(fn ($item) => [
                'product_id' => $item['product_id'] ?? null,
                'qty'        => $item['qty'] ?? '',
                'cost_price' => $item['cost_price'] ?? '',
            ])
            ->values();

        return view('admin.stock-ins.create', compact('products', 'initialItems'));
    }

    public function store(StockInRequest $request, StockService $stock): RedirectResponse
    {
        $data = $request->validated();
        $userId = $request->user()->id;

        $stockIn = DB::transaction(function () use ($data, $stock, $userId) {
            $stockIn = StockIn::create([
                'reference_no'  => Str::random(20), // sementara, diganti setelah id diketahui
                'user_id'       => $userId,
                'supplier_name' => $data['supplier_name'] ?? null,
                'received_at'   => $data['received_at'],
                'note'          => $data['note'] ?? null,
            ]);
            $stockIn->update(['reference_no' => 'SI-' . now()->format('Ymd') . '-' . str_pad((string) $stockIn->id, 4, '0', STR_PAD_LEFT)]);

            $items = collect($data['items']);
            $products = $stock->lockProducts($items->pluck('product_id')->all());

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada produk yang sudah dihapus. Muat ulang halaman lalu coba lagi.',
                    ]);
                }

                $qty = round((float) $item['qty'], 3);
                $cost = (int) $item['cost_price'];

                $stockIn->items()->create([
                    'product_id' => $product->id,
                    'qty'        => $qty,
                    'cost_price' => $cost,
                    'subtotal'   => (int) round($qty * $cost),
                ]);

                // Harga beli produk mengikuti pembelian terakhir; ikut tersimpan di record()
                $product->cost_price = $cost;

                $stock->record($product, StockMovement::TYPE_STOCK_IN, $qty, $stockIn, null, $userId);
            }

            return $stockIn;
        });

        return redirect()->route('admin.stock-ins.show', $stockIn)
            ->with('success', "Stok masuk {$stockIn->reference_no} tersimpan. Stok produk sudah bertambah.");
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['user', 'items.product.unit']);

        return view('admin.stock-ins.show', [
            'stockIn' => $stockIn,
            'total'   => $stockIn->items->sum('subtotal'),
        ]);
    }
}
