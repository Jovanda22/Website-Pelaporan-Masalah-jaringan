<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('laporan_id')
                  ->nullable()
                  ->constrained('laporans')
                  ->nullOnDelete();

            // Isi notifikasi
            $table->text('pesan');
            $table->boolean('is_read')->default(false);

            $table->timestamps();

            // Index untuk performa (notifikasi navbar & list)
            $table->index('user_id');
            $table->index('laporan_id');
            $table->index('is_read');
            $table->index('created_at');

            // paling sering dipakai: notif user yang belum dibaca
            $table->index(['user_id', 'is_read']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
