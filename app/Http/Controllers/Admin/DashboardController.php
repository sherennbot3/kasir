<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Support\Format;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $omzetHariIni = Sale::completed()->whereDate('created_at', today())->sum('total');

        $stats = [
            ['value' => Format::qty(Product::active()->count()),        'label' => 'Produk aktif',   'image' => 'icon-1.svg'],
            ['value' => Format::qty(Product::active()->lowStock()->count()), 'label' => 'Stok menipis', 'image' => 'icon-3.svg'],
            ['value' => Format::qty(Product::active()->outOfStock()->count()), 'label' => 'Stok habis', 'image' => 'icon-2.svg'],
            ['value' => Format::rupiah($omzetHariIni),                  'label' => 'Omzet hari ini', 'image' => 'icon-4.svg', 'small' => true],
        ];

        // Habis dan menipis: stok <= stok minimum
        $attention = Product::active()
            ->with('unit')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->limit(8)
            ->get();

        // Akun bawaan seeder yang passwordnya belum diganti
        $defaults = ['admin@toko.test' => 'Admin#12345', 'kasir@toko.test' => 'Kasir#12345'];
        $weakAccounts = User::whereIn('email', array_keys($defaults))->get()
            ->filter(fn (User $u) => Hash::check($defaults[$u->email], $u->password))
            ->pluck('email');

        return view('admin.dashboard', compact('stats', 'attention', 'weakAccounts'));
    }
}
