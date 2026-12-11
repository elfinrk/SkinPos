<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cashier_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('cashier_id', 100)->nullable();
            $table->integer('starting_cash')->default(0);
            $table->integer('cash_sales')->default(0);
            $table->integer('expected_cash')->default(0);
            $table->integer('actual_cash')->default(0);
            $table->integer('difference')->default(0);
            $table->string('notes', 255)->nullable();
            $table->string('shift_start', 20)->nullable();
            $table->string('shift_end', 20)->nullable();
            $table->string('shift_date', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cashier_shifts');
    }
};
