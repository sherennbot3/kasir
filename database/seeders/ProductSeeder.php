<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $units = Unit::pluck('id', 'name');

        // [nama, kategori, satuan, harga beli, harga jual, stok awal, stok minimum]
        // Barcode di bawah hanya contoh (fiktif), ganti dengan barcode produk asli.
        $rows = [
            ['Indomie Goreng',      'Makanan',      'pcs',     2800,  3500, 120,  20],
            ['Mie Sedaap Goreng',   'Makanan',      'pcs',     2700,  3400,  90,  20],
            ['Roti Tawar',          'Makanan',      'bungkus', 14000, 17000,  12,   5],
            ['Biskuit Cokelat',     'Makanan',      'bungkus', 6500,  8000,   35,  10],
            ['Beras 5 kg',          'Makanan',      'pcs',     62000, 72000,  15,   5],
            ['Gula Pasir 1 kg',     'Makanan',      'pcs',     14500, 16000,  24,  10],
            ['Minyak Goreng 1 L',   'Makanan',      'pcs',     16500, 18500,   9,  10], // menipis
            ['Telur Ayam',          'Makanan',      'kg',      26000, 29000, 12.5,  5], // contoh stok desimal
            ['Garam Halus',         'Makanan',      'pcs',     2500,  3500,  40,  10],
            ['Aqua 600 ml',         'Minuman',      'pcs',     2800,  4000,  86,  24],
            ['Teh Botol',           'Minuman',      'pcs',     3800,  5000,  60,  12],
            ['Kopi Sachet',         'Minuman',      'pcs',     1300,  2000, 200,  50],
            ['Susu Kental Manis',   'Minuman',      'pcs',     9500, 12000,   0,   6], // habis
            ['Teh Celup',           'Minuman',      'dus',     8500, 11000,  18,   6],
            ['Sabun Mandi',         'Rumah Tangga', 'pcs',     3800,  5500,  41,  10],
            ['Shampo Sachet',       'Rumah Tangga', 'pcs',      400,  1000, 300,  60],
            ['Deterjen 800 g',      'Rumah Tangga', 'pcs',     17500, 21000,  22,   8],
            ['Pasta Gigi',          'Rumah Tangga', 'pcs',     8500, 11000,  30,   8],
            ['Tisu Gulung',         'Rumah Tangga', 'pcs',     5500,  7500,   3,   6], // menipis
            ['Korek Api Gas',       'Lainnya',      'pcs',     2000,  3000,  50,  10],
        ];

        foreach ($rows as $i => [$name, $category, $unit, $cost, $sell, $stock, $min]) {
            $product = Product::firstOrCreate(
                ['barcode' => '8999990000' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'category_id'   => $categories[$category],
                    'unit_id'       => $units[$unit],
                    'name'          => $name,
                    'cost_price'    => $cost,
                    'selling_price' => $sell,
                    'stock'         => $stock,
                    'min_stock'     => $min,
                    'is_active'     => true,
                ]
            );

            // Stok awal dicatat di riwayat supaya kartu stok konsisten sejak awal
            if ($product->wasRecentlyCreated && $stock > 0) {
                StockMovement::create([
                    'product_id'  => $product->id,
                    'type'        => StockMovement::TYPE_OPNAME,
                    'qty_change'  => $stock,
                    'stock_after' => $stock,
                    'note'        => 'Stok awal (seeder)',
                ]);
            }
        }
    }
}
