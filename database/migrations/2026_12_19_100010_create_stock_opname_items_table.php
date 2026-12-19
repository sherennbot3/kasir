<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->decimal('system_stock', 12, 3);   // stok menurut sistem
            $table->decimal('physical_stock', 12, 3); // stok hasil hitung fisik
            $table->decimal('difference', 12, 3);     // physical - system (bisa negatif)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_opname_items');
    }
};
