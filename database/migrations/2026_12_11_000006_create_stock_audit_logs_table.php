<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('item_id', 20)->nullable();
            $table->string('item_name', 255)->nullable();
            $table->string('user_name', 100)->nullable();
            $table->string('change_type', 10)->default('masuk');
            $table->integer('quantity')->default(0);
            $table->string('reason', 255)->nullable();
            $table->string('log_time', 20)->nullable();
            $table->string('log_date', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_audit_logs');
    }
};
