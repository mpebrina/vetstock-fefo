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
        Schema::table('stok_mutasi', function (Blueprint $table): void {
            $table->string('kode_referensi', 50)->nullable()->index()->after('stok_obat_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stok_mutasi', function (Blueprint $table): void {
            $table->dropIndex(['kode_referensi']);
            $table->dropColumn('kode_referensi');
        });
    }
};
