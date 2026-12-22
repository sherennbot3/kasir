<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $products = Product::query()
            ->with(['category', 'unit'])
            ->search($request->string('q')->toString())
            ->when($request->integer('category'), fn ($q, $id) => $q->where('category_id', $id))
            ->when($status, function ($q, $status) {
                return match ($status) {
                    'active'   => $q->where('is_active', true),
                    'inactive' => $q->where('is_active', false),
                    'low'      => $q->lowStock(),
                    'out'      => $q->outOfStock(),
                    default    => $q,
                };
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products'   => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product'    => new Product(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
            'units'      => Unit::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['min_stock'] = (float) ($data['min_stock'] ?? 0);
        $data['stock'] = (float) ($data['stock'] ?? 0);
        $data['image'] = $request->hasFile('image')
            ? $request->file('image')->store('products', 'public')
            : null;

        try {
            DB::transaction(function () use ($data, $request) {
                $product = Product::create($data);

                // Stok awal dicatat di riwayat stok
                if ($data['stock'] > 0) {
                    StockMovement::create([
                        'product_id'  => $product->id,
                        'type'        => StockMovement::TYPE_OPNAME,
                        'qty_change'  => $data['stock'],
                        'stock_after' => $data['stock'],
                        'note'        => 'Stok awal',
                        'user_id'     => $request->user()->id,
                    ]);
                }
            });
        } catch (Throwable $e) {
            if ($data['image']) {
                Storage::disk('public')->delete($data['image']);
            }
            throw $e;
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
            'units'      => Unit::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        // 'stock' sengaja tidak ikut: stok hanya berubah lewat Stok Masuk / Opname / Penjualan
        $data = $request->safe()->except(['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['min_stock'] = (float) ($data['min_stock'] ?? 0);

        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        $product->update($data);

        $imageChanged = array_key_exists('image', $data) && $data['image'] !== $oldImage;
        if ($imageChanged && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Soft delete: riwayat penjualan dan stok tetap utuh. File gambar dibiarkan.
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" dihapus. Riwayat transaksi tetap tersimpan.");
    }
}
