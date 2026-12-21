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
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE agendas DROP CONSTRAINT IF EXISTS agendas_jenis_kegiatan_check');
            DB::statement("ALTER TABLE agendas ADD CONSTRAINT agendas_jenis_kegiatan_check CHECK (jenis_kegiatan::text = ANY (ARRAY['rapat'::character varying, 'perjalanan_dinas'::character varying, 'workshop_seminar'::character varying, 'logistik'::character varying, 'lainnya'::character varying]::text[]))");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE agendas DROP CONSTRAINT IF EXISTS agendas_jenis_kegiatan_check');
            DB::statement("ALTER TABLE agendas ADD CONSTRAINT agendas_jenis_kegiatan_check CHECK (jenis_kegiatan::text = ANY (ARRAY['rapat'::character varying, 'perjalanan_dinas'::character varying, 'workshop_seminar'::character varying, 'logistik'::character varying]::text[]))");
        }
    }
};
