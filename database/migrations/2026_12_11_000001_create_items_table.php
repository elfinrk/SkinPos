<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->string('sku', 20)->primary();
            $table->string('name');
            $table->enum('type', ['Produk', 'Layanan'])->default('Produk');
            $table->integer('price')->default(0);
            $table->integer('stock')->default(0);
            $table->string('exp', 20)->nullable();
            $table->integer('sold')->default(0);
            $table->boolean('is_critical_stock')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
