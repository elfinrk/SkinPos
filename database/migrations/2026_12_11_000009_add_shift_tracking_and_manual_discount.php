<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->string('status', 20)->default('closed')->after('cashier_id');
            $table->timestamp('opened_at')->nullable()->after('shift_date');
            $table->timestamp('closed_at')->nullable()->after('opened_at');
            $table->index('status');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_id')->nullable()->after('cashier_id');
            $table->integer('manual_discount_amount')->default(0)->after('discount_amount');
            $table->index('shift_id');
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->unsignedBigInteger('shift_id')->nullable()->after('cashier_id');
            $table->index('shift_id');
        });
    }

    public function down(): void
    {
        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'opened_at', 'closed_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['shift_id']);
            $table->dropColumn(['shift_id', 'manual_discount_amount']);
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropIndex(['shift_id']);
            $table->dropColumn('shift_id');
        });
    }
};
