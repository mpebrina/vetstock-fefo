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
        Schema::create('notification_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('stok_obat_id')->constrained('stok_obat')->cascadeOnDelete();
            $table->enum('status_snapshot', ['warning', 'expired']);
            $table->timestamp('read_at');
            $table->timestamps();

            $table->unique(['user_id', 'stok_obat_id', 'status_snapshot'], 'uq_notif_reads_user_batch_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_reads');
    }
};
