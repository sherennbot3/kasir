<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Riwayat stok: hanya ditambah, tidak pernah diubah atau dihapus.
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->string('type', 20);                 // sale | void | stock_in | opname
            $table->decimal('qty_change', 12, 3);       // bertanda: +10 atau -3
            $table->decimal('stock_after', 12, 3);      // stok setelah kejadian
            $table->nullableMorphs('reference');        // reference_type + reference_id
            $table->string('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['product_id', 'created_at']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
