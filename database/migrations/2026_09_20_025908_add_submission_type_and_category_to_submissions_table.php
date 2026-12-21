<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Jenis pertanggungan: kuitansi | asprak_honor | narasumber
            $table->string('submission_type')->default('kuitansi')->after('user_id');

            // Kategori khusus untuk pertanggungan kuitansi: konsumsi | barang
            $table->string('category')->nullable()->after('submission_type');

            // Detail anggaran (array JSON: [{deskripsi, harga, jumlah, subtotal}])
            $table->json('budget_details')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['submission_type', 'category', 'budget_details']);
        });
    }
};
