<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->string('phone', 20)->primary();
            $table->string('name');
            $table->date('birth_date')->nullable();
            $table->decimal('discount_rate', 5, 4)->default(0.1000);
            $table->string('status_label', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
