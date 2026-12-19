<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no', 30)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('supplier_name', 150)->nullable(); // teks bebas, tanpa tabel supplier
            $table->dateTime('received_at');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index('received_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
