<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from'   => ['nullable', 'date'],
            'to'     => ['nullable', 'date'],
            'status' => ['nullable', Rule::in([Sale::STATUS_COMPLETED, Sale::STATUS_VOID])],
            'method' => ['nullable', Rule::in(array_keys(Sale::PAYMENT_METHODS))],
        ]);

        $filtered = fn () => Sale::query()
            ->when($request->string('q')->toString(), fn ($q, $term) => $q->where('invoice_no', 'like', "%{$term}%"))
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->when($request->string('method')->toString(), fn ($q, $method) => $q->where('payment_method', $method))
            ->when($request->integer('cashier'), fn ($q, $id) => $q->where('user_id', $id))
            ->when($request->date('from'), fn ($q, $date) => $q->where('created_at', '>=', $date->startOfDay()))
            ->when($request->date('to'), fn ($q, $date) => $q->where('created_at', '<=', $date->endOfDay()));

        $sales = $filtered()->with('cashier')->withCount('items')->latest()->paginate(20)->withQueryString();

        // Ringkasan hanya menghitung transaksi yang tidak dibatalkan
        $completedIds = $filtered()->completed()->select('id');
        $revenue = (int) $filtered()->completed()->sum('total');
        $cost = (float) SaleItem::whereIn('sale_id', $completedIds)->sum(DB::raw('cost_price * qty'));

        $summary = [
            'count'  => $filtered()->completed()->count(),
            'total'  => $revenue,
            'profit' => (int) round($revenue - $cost),
        ];

        return view('admin.sales.index', [
            'sales'    => $sales,
            'summary'  => $summary,
            'cashiers' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function show(Sale $sale): View
    {
        $sale->load(['items', 'cashier', 'voidedBy']);

        return view('admin.sales.show', compact('sale'));
    }

    /**
     * Batalkan transaksi: status menjadi void dan stok semua barang dikembalikan.
     */
    public function void(Request $request, Sale $sale, StockService $stock): RedirectResponse
    {
        $data = $request->validateWithBag('void', [
            'reason' => ['required', 'string', 'min:3', 'max:255'],
        ]);
        $userId = $request->user()->id;

        DB::transaction(function () use ($sale, $data, $stock, $userId) {
            // Kunci baris transaksi supaya dua admin tidak membatalkan bersamaan
            $locked = Sale::query()->whereKey($sale->id)->lockForUpdate()->firstOrFail();

            if ($locked->isVoid()) {
                throw ValidationException::withMessages(['reason' => 'Transaksi ini sudah dibatalkan sebelumnya.'])->errorBag('void');
            }

            $items = $locked->items()->get();
            // withTrashed: stok tetap dikembalikan walau produknya sudah dihapus
            $products = $stock->lockProducts($items->pluck('product_id')->all(), withTrashed: true);

            foreach ($items as $item) {
                $product = $products->get($item->product_id);

                if (! $product) {
                    throw new RuntimeException("Produk #{$item->product_id} tidak ditemukan saat membatalkan {$locked->invoice_no}.");
                }

                $stock->record(
                    $product,
                    StockMovement::TYPE_VOID,
                    (float) $item->qty,
                    $locked,
                    Str::limit("Pembatalan {$locked->invoice_no}: {$data['reason']}", 250, ''),
                    $userId,
                );
            }

            $locked->update([
                'status'      => Sale::STATUS_VOID,
                'voided_by'   => $userId,
                'voided_at'   => now(),
                'void_reason' => $data['reason'],
            ]);
        });

        return redirect()->route('admin.sales.show', $sale)
            ->with('success', "Transaksi {$sale->invoice_no} dibatalkan dan stok sudah dikembalikan.");
    }
}
