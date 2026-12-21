<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('stages')
            ->where('name', 'Pengiriman Berkas Keuangan Tel-U')
            ->update(['name' => 'Posisi Keuangan Tel-U']);

        DB::table('submissions')
            ->where('current_stage', 'Pengiriman Berkas Keuangan Tel-U')
            ->update(['current_stage' => 'Posisi Keuangan Tel-U']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('stages')
            ->where('name', 'Posisi Keuangan Tel-U')
            ->update(['name' => 'Pengiriman Berkas Keuangan Tel-U']);

        DB::table('submissions')
            ->where('current_stage', 'Posisi Keuangan Tel-U')
            ->update(['current_stage' => 'Pengiriman Berkas Keuangan Tel-U']);
    }
};
