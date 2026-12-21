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
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Data Kegiatan
            $table->string('nama_kegiatan');
            $table->enum('jenis_kegiatan', ['rapat', 'perjalanan_dinas', 'workshop_seminar', 'logistik', 'lainnya']);
            $table->date('tanggal');
            $table->string('waktu', 100);
            $table->string('lokasi');
            $table->text('deskripsi')->nullable();

            // Status
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'dibatalkan', 'selesai'])->default('menunggu');

            // Hasil Pelaksanaan (diisi saat User menyelesaikan agenda)
            $table->json('dokumentasi_files')->nullable();
            $table->decimal('anggaran', 15, 2)->nullable();
            $table->text('keterangan_hasil')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Pembatalan oleh User
            $table->text('alasan_pembatalan')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // Otorisator (persiapan integrasi)
            $table->foreignId('otorisator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamp('otorisator_action_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
