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
        Schema::create('stok_obat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obat')->cascadeOnDelete();
            $table->string('nomor_batch');
            $table->integer('jumlah')->default(0);
            $table->date('tanggal_masuk');
            $table->date('tanggal_expired');
            $table->timestamps();

            $table->index(['obat_id', 'tanggal_expired', 'tanggal_masuk'], 'idx_stok_obat_fefo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_obat');
    }
};
