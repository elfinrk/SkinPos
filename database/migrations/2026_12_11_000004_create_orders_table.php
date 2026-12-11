<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->string('order_number', 30)->primary();
            $table->string('cashier_id', 100)->nullable();
            $table->string('member_id', 20)->nullable();
            $table->longText('items_json');
            $table->longText('member_json')->nullable();
            $table->integer('subtotal')->default(0);
            $table->integer('discount_amount')->default(0);
            $table->integer('total_amount')->default(0);
            $table->string('payment_method', 20)->nullable();
            $table->string('status', 20)->default('completed');
            $table->string('cancel_reason', 255)->nullable();
            $table->longText('voucher_json')->nullable();
            $table->integer('amount_paid')->nullable();
            $table->integer('change_due')->default(0);
            $table->string('order_time', 20)->nullable();
            $table->string('order_date', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
