<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            // salinan data saat transaksi, supaya laporan lama tidak berubah
            $table->string('product_name', 150);
            $table->decimal('qty', 12, 3);
            $table->unsignedBigInteger('price');      // harga jual saat itu
            $table->unsignedBigInteger('cost_price'); // harga beli saat itu
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('subtotal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
