<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cashier_shifts', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() === 'sqlite') {
                // Avoid table-rebuild foreign key ALTER on older SQLite runtimes (e.g. vercel-php)
                $table->unsignedBigInteger('user_id')->nullable()->index();
            } else {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
        });

        // Retire any legacy shared open shift rows without user ownership
        DB::table('cashier_shifts')
            ->where('status', 'open')
            ->whereNull('user_id')
            ->update([
                'status' => 'closed',
                'notes' => 'Ditutup otomatis saat migrasi shift per akun kasir',
                'shift_end' => now()->format('H.i'),
                'closed_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('cashier_shifts', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() === 'sqlite') {
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            } else {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
