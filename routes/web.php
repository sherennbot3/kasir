<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StockCardController;
use App\Http\Controllers\Admin\StockInController;
use App\Http\Controllers\Admin\StockOpnameController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Kasir\PosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Kasir\SaleController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login dan role
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'kasir.index');
});

// Login / logout
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Profil sendiri: ganti nama dan password (admin dan kasir)
Route::middleware(['auth', EnsureRole::class . ':admin,kasir'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Area admin (hanya role admin)
Route::middleware(['auth', EnsureRole::class . ':admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('units', UnitController::class)->only(['store', 'update', 'destroy']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('stock-ins', StockInController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('products/{product}/stock-card', StockCardController::class)->name('products.stock-card');
        Route::resource('stock-opnames', StockOpnameController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('sales', [AdminSaleController::class, 'index'])->name('sales.index');
        Route::get('sales/{sale}', [AdminSaleController::class, 'show'])->name('sales.show');
        Route::post('sales/{sale}/void', [AdminSaleController::class, 'void'])->name('sales.void');
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('products', [ReportController::class, 'products'])->name('products');
            Route::get('stock', [ReportController::class, 'stock'])->name('stock');
        });
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        // Berikutnya: dashboard grafik
    });

// Area kasir (kasir dan admin; admin boleh membuka untuk uji coba)
Route::middleware(['auth', EnsureRole::class . ':kasir,admin'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('index');
        Route::post('/checkout', [SaleController::class, 'store'])->name('checkout');
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    });
