<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockOpnameRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to'   => ['nullable', 'date'],
        ]);

        $opnames = StockOpname::query()
            ->with('user')
            ->withCount('items')
            ->withCount(['items as diff_count' => fn ($q) => $q->where('difference', '!=', 0)])
            ->when($request->string('q')->toString(), fn ($q, $term) => $q->where('reference_no', 'like', "%{$term}%"))
            ->when($request->date('from'), fn ($q, $date) => $q->where('opname_at', '>=', $date->startOfDay()))
            ->when($request->date('to'), fn ($q, $date) => $q->where('opname_at', '<=', $date->endOfDay()))
            ->latest('opname_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.stock-opnames.index', compact('opnames'));
    }

    public function create(): View
    {
        return view('admin.stock-opnames.create', [
            'products'   => Product::with(['category', 'unit'])->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StockOpnameRequest $request, StockService $stock): RedirectResponse
    {
        $data = $request->validated();
        $userId = $request->user()->id;

        // Hanya produk yang diisi stok fisiknya
        $counts = collect($data['counts'])->filter(fn ($value) => $value !== null && $value !== '');

        if ($counts->isEmpty()) {
            throw ValidationException::withMessages(['counts' => 'Isi stok fisik minimal satu produk.']);
        }

        $opname = DB::transaction(function () use ($data, $counts, $stock, $userId) {
            $opname = StockOpname::create([
                'reference_no' => Str::random(20), // sementara, diganti setelah id diketahui
                'user_id'      => $userId,
                'opname_at'    => $data['opname_at'],
                'note'         => $data['note'] ?? null,
            ]);
            $opname->update(['reference_no' => 'SO-' . now()->format('Ymd') . '-' . str_pad((string) $opname->id, 4, '0', STR_PAD_LEFT)]);

            $products = $stock->lockProducts($counts->keys()->map(fn ($id) => (int) $id)->all());

            foreach ($counts as $id => $value) {
                $product = $products->get((int) $id);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'counts' => 'Ada produk yang sudah dihapus. Muat ulang halaman lalu coba lagi.',
                    ]);
                }

                // Stok sistem diambil dari database saat ini (sudah dikunci), bukan dari angka di layar,
                // sehingga penjualan yang terjadi saat menghitung tidak membuat selisih salah.
                $system = round((float) $product->stock, 3);
                $physical = round((float) $value, 3);
                $difference = round($physical - $system, 3);

                $opname->items()->create([
                    'product_id'     => $product->id,
                    'system_stock'   => $system,
                    'physical_stock' => $physical,
                    'difference'     => $difference,
                ]);

                if (abs($difference) > 0.0005) {
                    $stock->record(
                        $product,
                        StockMovement::TYPE_OPNAME,
                        $difference,
                        $opname,
                        "Stok opname {$opname->reference_no}",
                        $userId,
                    );
                }
            }

            return $opname;
        });

        return redirect()->route('admin.stock-opnames.show', $opname)
            ->with('success', "Opname {$opname->reference_no} tersimpan. Stok sudah disesuaikan dengan hasil hitung.");
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['user', 'items.product.unit']);

        return view('admin.stock-opnames.show', [
            'opname'    => $stockOpname,
            'diffCount' => $stockOpname->items->filter(fn ($item) => abs($item->difference) > 0.0005)->count(),
        ]);
    }
}
