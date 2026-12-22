<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Satu-satunya pintu perubahan stok. Semua kode yang mengubah stok
 * (stok masuk, penjualan, void, opname) harus lewat sini supaya
 * angka stok dan riwayat (stock_movements) selalu sejalan.
 *
 * Wajib dipanggil di dalam DB::transaction().
 */
class StockService
{
    /**
     * Kunci baris produk selama transaksi berjalan.
     * Diurutkan berdasarkan id supaya dua transaksi tidak saling menunggu (deadlock).
     *
     * @param  array<int, int|string>  $ids
     * @param  bool  $withTrashed  sertakan produk yang sudah dihapus (dipakai saat void)
     * @return Collection<int, Product>  dikunci per id
     */
    public function lockProducts(array $ids, bool $withTrashed = false): Collection
    {
        return Product::query()
            ->when($withTrashed, fn ($q) => $q->withTrashed())
            ->whereIn('id', array_unique($ids))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    /**
     * Ubah stok satu produk dan catat riwayatnya.
     * $qtyChange bertanda: positif menambah, negatif mengurangi.
     * Produk harus sudah dikunci lewat lockProducts().
     *
     * @throws InsufficientStockException jika stok akan menjadi minus
     */
    public function record(
        Product $product,
        string $type,
        float $qtyChange,
        ?Model $reference = null,
        ?string $note = null,
        ?int $userId = null,
    ): StockMovement {
        $qtyChange = round($qtyChange, 3);
        $after = round((float) $product->stock + $qtyChange, 3);

        if ($after < 0) {
            throw new InsufficientStockException($product, abs($qtyChange));
        }

        // save() ikut menyimpan perubahan lain pada $product (misalnya harga beli baru)
        $product->stock = $after;
        $product->save();

        return StockMovement::create([
            'product_id'     => $product->id,
            'type'           => $type,
            'qty_change'     => $qtyChange,
            'stock_after'    => $after,
            'reference_type' => $reference?->getMorphClass(),
            'reference_id'   => $reference?->getKey(),
            'note'           => $note,
            'user_id'        => $userId,
        ]);
    }
}
