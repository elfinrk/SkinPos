<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name')->default('Esthetic Rosereve Japan');
            $table->string('clinic_address')->nullable();
            $table->decimal('tax_rate', 5, 2)->default(11.00);
            $table->decimal('service_charge_rate', 5, 2)->default(0.00);
            $table->decimal('therapist_commission_rate', 5, 2)->default(10.00);
            $table->timestamps();
        });

        Schema::create('therapists', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('specialty', 100)->nullable();
            $table->decimal('commission_rate', 5, 2)->default(10.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->string('cashier_id', 100);
            $table->enum('type', ['in', 'out']);
            $table->integer('amount');
            $table->string('reason', 255);
            $table->string('movement_time', 20);
            $table->string('movement_date', 30);
            $table->timestamps();
            $table->index('movement_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
        Schema::dropIfExists('therapists');
        Schema::dropIfExists('store_settings');
    }
};
