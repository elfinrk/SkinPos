<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->integer('cost_price')->default(0)->after('price');
            $table->longText('variants_json')->nullable()->after('is_critical_stock');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->string('discount_type', 20)->default('percent')->after('type');
            $table->integer('min_purchase')->default(0)->after('value_detail');
            $table->date('valid_until')->nullable()->after('min_purchase');
            $table->integer('quota')->nullable()->after('valid_until');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->integer('total_cost')->default(0)->after('subtotal');
            $table->integer('tax_amount')->default(0)->after('discount_amount');
            $table->integer('service_charge_amount')->default(0)->after('tax_amount');
            $table->longText('payments_json')->nullable()->after('payment_method');
            $table->string('therapist_name', 100)->nullable()->after('cashier_id');
            $table->integer('therapist_commission')->default(0)->after('therapist_name');
            $table->string('bill_label', 100)->nullable()->after('member_id');

            $table->index(['status', 'order_date']);
        });

        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->integer('qris_sales')->default(0)->after('cash_sales');
            $table->integer('debit_sales')->default(0)->after('qris_sales');
            $table->integer('other_sales')->default(0)->after('debit_sales');
            $table->integer('cash_in')->default(0)->after('other_sales');
            $table->integer('cash_out')->default(0)->after('cash_in');
            $table->index('shift_date');
        });

        Schema::table('stock_audit_logs', function (Blueprint $table) {
            $table->string('supplier_name', 100)->nullable()->after('reason');
            $table->integer('system_stock')->nullable()->after('supplier_name');
            $table->integer('physical_stock')->nullable()->after('system_stock');
            $table->index('item_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['cost_price', 'variants_json']);
        });
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn(['discount_type', 'min_purchase', 'valid_until', 'quota']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status', 'order_date']);
            $table->dropColumn([
                'total_cost',
                'tax_amount',
                'service_charge_amount',
                'payments_json',
                'therapist_name',
                'therapist_commission',
                'bill_label',
            ]);
        });
        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->dropIndex(['shift_date']);
            $table->dropColumn(['qris_sales', 'debit_sales', 'other_sales', 'cash_in', 'cash_out']);
        });
        Schema::table('stock_audit_logs', function (Blueprint $table) {
            $table->dropIndex(['item_id']);
            $table->dropColumn(['supplier_name', 'system_stock', 'physical_stock']);
        });
    }
};
