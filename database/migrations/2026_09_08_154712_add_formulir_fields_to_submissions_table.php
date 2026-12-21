<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Data Pembayaran (diisi Admin untuk Direct Payment)
            $table->string('formulir_account_name')->nullable()->after('account_number');
            $table->string('formulir_account_number')->nullable()->after('formulir_account_name');
            $table->string('formulir_bank_name')->nullable()->after('formulir_account_number');

            // Persetujuan
            $table->string('formulir_approved_by')->nullable()->after('formulir_bank_name');       // Disetujui Oleh
            $table->string('formulir_known_by')->nullable()->after('formulir_approved_by');        // Mengetahui/Menyetujui
            $table->string('formulir_verified_by')->nullable()->after('formulir_known_by');        // Verifikasi
            $table->string('formulir_paid_by')->nullable()->after('formulir_verified_by');         // Fiat Bayar

            // Timestamp saat formulir diisi
            $table->timestamp('formulir_filled_at')->nullable()->after('formulir_paid_by');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn([
                'formulir_account_name',
                'formulir_account_number',
                'formulir_bank_name',
                'formulir_approved_by',
                'formulir_known_by',
                'formulir_verified_by',
                'formulir_paid_by',
                'formulir_filled_at',
            ]);
        });
    }
};
