<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bahan_bakus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('supplier')->nullable();
            $table->string('unit', 30);
            $table->decimal('current_stock', 12, 3)->default(0); // 3 desimal agar 0.018 kg (18 gram) tidak terbulatkan
            $table->decimal('minimum_stock', 12, 3)->default(0); // 3 desimal untuk batas minimum stok
            $table->decimal('purchase_price', 12, 2)->default(0); // 2 desimal sudah pas untuk harga Rupiah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_bakus');
    }
};