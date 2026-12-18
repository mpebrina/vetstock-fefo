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
        Schema::table('obat', function (Blueprint $table): void {
            $table->decimal('stok_minimum', 10, 2)->default(10)->change();
        });

        Schema::table('stok_obat', function (Blueprint $table): void {
            $table->decimal('jumlah', 10, 2)->default(0)->change();
        });

        Schema::table('stok_mutasi', function (Blueprint $table): void {
            $table->decimal('jumlah', 10, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('obat', function (Blueprint $table): void {
            $table->integer('stok_minimum')->default(10)->change();
        });

        Schema::table('stok_obat', function (Blueprint $table): void {
            $table->integer('jumlah')->default(0)->change();
        });

        Schema::table('stok_mutasi', function (Blueprint $table): void {
            $table->integer('jumlah')->change();
        });
    }
};
