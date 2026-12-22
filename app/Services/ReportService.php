<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Carbon;

/**
 * Perhitungan laporan. Semua angka rupiah berupa bilangan bulat.
 * Hanya transaksi berstatus "completed" yang dihitung (void tidak ikut).
 */
class ReportService
{
    /**
     * Penjualan dan laba kotor per hari atau per bulan, plus rekap per kasir dan per metode bayar.
     */
    public function sales(Carbon $from, Carbon $to, string $group = 'day', ?int $cashierId = null, ?string $method = null): array
    {
        // Filter bersama; semua kolom memakai nama tabel "sales" supaya aman dipakai bersama join
        $filter = fn ($query) => $query
            ->whereBetween('sales.created_at', [$from, $to])
            ->when($cashierId, fn ($q) => $q->where('sales.user_id', $cashierId))
            ->when($method, fn ($q) => $q->where('sales.payment_method', $method));

        $daily = $filter(Sale::query())
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->selectRaw('DATE(sales.created_at) as period, COUNT(*) as transactions, SUM(sales.subtotal) as gross, SUM(sales.discount) as discount, SUM(sales.total) as net')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // HPP dari harga beli yang disalin ke sale_items saat transaksi
        $costs = $filter(SaleItem::query()->join('sales', 'sales.id', '=', 'sale_items.sale_id'))
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->selectRaw('DATE(sales.created_at) as period, SUM(sale_items.cost_price * sale_items.qty) as cost')
            ->groupBy('period')
            ->pluck('cost', 'period');

        $days = $daily->map(fn ($row) => [
            'period'       => (string) $row->period,
            'transactions' => (int) $row->transactions,
            'gross'        => (int) $row->gross,
            'discount'     => (int) $row->discount,
            'net'          => (int) $row->net,
            'cost'         => (int) round((float) ($costs[$row->period] ?? 0)),
        ])->all();

        if ($group === 'month') {
            $rows = collect($days)
                ->groupBy(fn ($day) => substr($day['period'], 0, 7))
                ->map(fn ($items, $key) => [
                    'period'       => $key,
                    'transactions' => $items->sum('transactions'),
                    'gross'        => $items->sum('gross'),
                    'discount'     => $items->sum('discount'),
                    'net'          => $items->sum('net'),
                    'cost'         => $items->sum('cost'),
                ])
                ->values()
                ->all();
        } else {
            $rows = $days;
        }

        $rows = array_map(function (array $row) use ($group) {
            $row['profit'] = $row['net'] - $row['cost'];
            $row['label'] = $group === 'month'
                ? Carbon::createFromFormat('Y-m-d', $row['period'] . '-01')->translatedFormat('F Y')
                : Carbon::parse($row['period'])->translatedFormat('l, d M Y');

            return $row;
        }, $rows);

        $net = array_sum(array_column($days, 'net'));
        $cost = array_sum(array_column($days, 'cost'));
        $transactions = array_sum(array_column($days, 'transactions'));

        $summary = [
            'transactions' => $transactions,
            'gross'        => array_sum(array_column($days, 'gross')),
            'discount'     => array_sum(array_column($days, 'discount')),
            'net'          => $net,
            'cost'         => $cost,
            'profit'       => $net - $cost,
            'margin'       => $net > 0 ? round(($net - $cost) / $net * 100, 1) : 0.0,
            'average'      => $transactions > 0 ? (int) round($net / $transactions) : 0,
        ];

        $byCashier = $filter(Sale::query()->join('users', 'users.id', '=', 'sales.user_id'))
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->selectRaw('users.name as name, COUNT(*) as transactions, SUM(sales.total) as net')
            ->groupBy('sales.user_id', 'users.name')
            ->orderByDesc('net')
            ->get()
            ->map(fn ($row) => ['name' => $row->name, 'transactions' => (int) $row->transactions, 'net' => (int) $row->net])
            ->all();

        $byMethod = $filter(Sale::query())
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->selectRaw('sales.payment_method as method, COUNT(*) as transactions, SUM(sales.total) as net')
            ->groupBy('sales.payment_method')
            ->orderByDesc('net')
            ->get()
            ->map(fn ($row) => [
                'name'         => Sale::PAYMENT_METHODS[$row->method] ?? $row->method,
                'transactions' => (int) $row->transactions,
                'net'          => (int) $row->net,
            ])
            ->all();

        $void = $filter(Sale::query())
            ->where('sales.status', Sale::STATUS_VOID)
            ->selectRaw('COUNT(*) as c, COALESCE(SUM(sales.total), 0) as t')
            ->first();

        return [
            'group'     => $group,
            'rows'      => $rows,
            'summary'   => $summary,
            'byCashier' => $byCashier,
            'byMethod'  => $byMethod,
            'void'      => ['count' => (int) $void->c, 'total' => (int) $void->t],
            'from'      => $from,
            'to'        => $to,
        ];
    }

    /**
     * Produk terjual pada periode tertentu.
     * Penjualan per produk adalah jumlah subtotal item, belum dikurangi diskon transaksi.
     */
    public function products(Carbon $from, Carbon $to, ?int $categoryId = null, string $sort = 'qty'): array
    {
        $rows = SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->join('units', 'units.id', '=', 'products.unit_id')
            ->where('sales.status', Sale::STATUS_COMPLETED)
            ->whereBetween('sales.created_at', [$from, $to])
            ->when($categoryId, fn ($q) => $q->where('products.category_id', $categoryId))
            ->selectRaw('sale_items.product_id as id, products.name as name, categories.name as category, units.name as unit, SUM(sale_items.qty) as qty, SUM(sale_items.subtotal) as revenue, SUM(sale_items.cost_price * sale_items.qty) as cost')
            ->groupBy('sale_items.product_id', 'products.name', 'categories.name', 'units.name')
            ->get()
            ->map(function ($row) {
                $revenue = (int) $row->revenue;
                $cost = (int) round((float) $row->cost);

                return [
                    'id'       => (int) $row->id,
                    'name'     => $row->name,
                    'category' => $row->category,
                    'unit'     => $row->unit,
                    'qty'      => round((float) $row->qty, 3),
                    'revenue'  => $revenue,
                    'cost'     => $cost,
                    'profit'   => $revenue - $cost,
                ];
            });

        $key = in_array($sort, ['revenue', 'profit'], true) ? $sort : 'qty';
        $rows = $rows->sortByDesc($key)->values();

        return [
            'rows'   => $rows->all(),
            'totals' => [
                'products' => $rows->count(),
                'revenue'  => $rows->sum('revenue'),
                'cost'     => $rows->sum('cost'),
                'profit'   => $rows->sum('profit'),
            ],
            'sort' => $key,
            'from' => $from,
            'to'   => $to,
        ];
    }

    /**
     * Posisi stok saat ini beserta nilainya.
     */
    public function stock(?int $categoryId = null, ?string $status = null): array
    {
        $rows = Product::query()
            ->with(['category', 'unit'])
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($status, function ($q, $status) {
                return match ($status) {
                    'low'      => $q->lowStock(),
                    'out'      => $q->outOfStock(),
                    'active'   => $q->active(),
                    'inactive' => $q->where('is_active', false),
                    default    => $q,
                };
            })
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => [
                'name'          => $p->name,
                'barcode'       => $p->barcode,
                'category'      => $p->category->name,
                'unit'          => $p->unit->name,
                'stock'         => (float) $p->stock,
                'min_stock'     => (float) $p->min_stock,
                'cost_price'    => $p->cost_price,
                'selling_price' => $p->selling_price,
                'stock_value'   => (int) round($p->stock * $p->cost_price),
                'sale_value'    => (int) round($p->stock * $p->selling_price),
                'status'        => $p->stock_status,
                'active'        => $p->is_active,
            ]);

        return [
            'rows'   => $rows->all(),
            'totals' => [
                'products'    => $rows->count(),
                'stock_value' => $rows->sum('stock_value'),
                'sale_value'  => $rows->sum('sale_value'),
                'low'         => $rows->where('status', 'low')->count(),
                'out'         => $rows->where('status', 'out')->count(),
            ],
        ];
    }
}
