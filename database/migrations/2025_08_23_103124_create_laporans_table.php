<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Isi laporan
            $table->text('keterangan');
            $table->string('lampiran', 255)->nullable();

            // Status proses
            $table->enum('status', ['Dilaporkan', 'Diproses', 'Selesai', 'Dibatalkan'])
                  ->default('Dilaporkan');

            // Hasil klasifikasi prioritas
            $table->enum('prioritas_prediksi', ['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah'])->nullable();
            $table->enum('prioritas_final',   ['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah'])->nullable();
            $table->decimal('score_prediksi', 5, 4)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('model_version', 20)->nullable();
            $table->timestamp('predicted_at')->nullable();

            // Penyelesaian & update admin
            $table->timestamp('resolved_at')->nullable();
            $table->text('keterangan_update')->nullable();

            $table->timestamps();

            // Index (opsional tapi bagus)
            $table->index('status');
            $table->index('prioritas_prediksi');
            $table->index('prioritas_final');
            $table->index('predicted_at');
            $table->index('resolved_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
