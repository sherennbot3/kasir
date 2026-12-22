<?php

namespace App\Http\Controllers\Kasir;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    /**
     * Checkout dari layar kasir (dipanggil lewat fetch, balasan JSON).
     */
    public function store(CheckoutRequest $request, StockService $stock): JsonResponse
    {
        $data = $request->validated();
        $userId = $request->user()->id;
        $token = $data['client_token'];

        try {
            // Kunci per token: dua permintaan dengan token sama tidak akan jalan bersamaan
            return Cache::lock("checkout:{$token}", 10)->block(5, function () use ($data, $userId, $stock, $token) {
                // Token yang sudah pernah sukses: kembalikan hasil lama, jangan buat transaksi baru
                if ($cached = Cache::get("checkout-result:{$token}")) {
                    return response()->json($cached);
                }

                $payload = DB::transaction(fn () => $this->createSale($data, $userId, $stock));
                Cache::put("checkout-result:{$token}", $payload, now()->addMinutes(30));

                return response()->json($payload, 201);
            });
        } catch (InsufficientStockException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'stocks'  => [['id' => $e->product->id, 'stock' => (float) $e->product->stock]],
            ], 422);
        } catch (LockTimeoutException) {
            return response()->json(['message' => 'Transaksi sedang diproses. Tunggu sebentar lalu coba lagi.'], 409);
        }
    }

    /**
     * Riwayat penjualan hari ini. Kasir melihat miliknya sendiri, admin melihat semua.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $scope = fn () => Sale::query()
            ->whereDate('created_at', today())
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $sales = $scope()->with('cashier')->withCount('items')->latest()->paginate(25)->withQueryString();

        $completed = $scope()->completed();
        $summary = [
            'count' => (clone $completed)->count(),
            'total' => (int) (clone $completed)->sum('total'),
        ];

        return view('kasir.sales', compact('sales', 'summary'));
    }

    public function receipt(Request $request, Sale $sale): View
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $sale->user_id === $user->id, 403, 'Struk ini bukan milik Anda.');

        $sale->load(['items', 'cashier']);

        return view('kasir.receipt', [
            'sale'  => $sale,
            'store' => [
                'name'    => Setting::get('store_name', config('app.name')),
                'address' => Setting::get('store_address', ''),
                'phone'   => Setting::get('store_phone', ''),
                'footer'  => Setting::get('receipt_footer', 'Terima kasih atas kunjungan Anda'),
            ],
        ]);
    }

    /**
     * Seluruh proses penjualan. Wajib dipanggil di dalam DB::transaction().
     * Harga SELALU diambil dari database, bukan dari browser.
     */
    private function createSale(array $data, int $userId, StockService $stock): array
    {
        $items = collect($data['items']);
        $products = $stock->lockProducts($items->pluck('product_id')->all());

        $lines = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $product = $products->get((int) $item['product_id']);

            if (! $product || ! $product->is_active) {
                throw ValidationException::withMessages([
                    'items' => 'Ada produk yang sudah tidak dijual. Muat ulang halaman kasir.',
                ]);
            }

            $qty = round((float) $item['qty'], 3);
            $lineTotal = (int) round($qty * $product->selling_price);

            $subtotal += $lineTotal;
            $lines[] = ['product' => $product, 'qty' => $qty, 'line_total' => $lineTotal];
        }

        $discount = (int) ($data['discount'] ?? 0);
        if ($discount > $subtotal) {
            throw ValidationException::withMessages(['discount' => 'Diskon tidak boleh melebihi subtotal.']);
        }

        $total = $subtotal - $discount;
        $method = $data['payment_method'];
        $paid = $method === 'cash' ? (int) $data['paid_amount'] : $total;

        if ($paid < $total) {
            throw ValidationException::withMessages(['paid_amount' => 'Uang diterima kurang dari total belanja.']);
        }

        $sale = Sale::create([
            'invoice_no'     => Str::random(20), // sementara, diganti setelah id diketahui
            'user_id'        => $userId,
            'subtotal'       => $subtotal,
            'discount'       => $discount,
            'total'          => $total,
            'payment_method' => $method,
            'paid_amount'    => $paid,
            'change_amount'  => $paid - $total,
            'status'         => Sale::STATUS_COMPLETED,
        ]);
        $sale->update(['invoice_no' => 'INV-' . now()->format('ymd') . '-' . str_pad((string) $sale->id, 5, '0', STR_PAD_LEFT)]);

        $stocks = [];

        foreach ($lines as $line) {
            $product = $line['product'];

            // Harga jual dan harga beli disalin saat transaksi, supaya laporan lama tidak berubah
            $sale->items()->create([
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'qty'          => $line['qty'],
                'price'        => $product->selling_price,
                'cost_price'   => $product->cost_price,
                'discount'     => 0,
                'subtotal'     => $line['line_total'],
            ]);

            // Mengurangi stok dan mencatat riwayat. Melempar InsufficientStockException jika stok kurang.
            $stock->record($product, StockMovement::TYPE_SALE, -$line['qty'], $sale, null, $userId);

            $stocks[] = ['id' => $product->id, 'stock' => (float) $product->stock];
        }

        return [
            'ok'          => true,
            'sale_id'     => $sale->id,
            'invoice_no'  => $sale->invoice_no,
            'total'       => $total,
            'paid'        => $paid,
            'change'      => $paid - $total,
            'receipt_url' => route('kasir.sales.receipt', $sale),
            'stocks'      => $stocks,
        ];
    }
}
