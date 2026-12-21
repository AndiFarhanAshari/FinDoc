<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add revision_note, revision_file_path columns to stages
     * and fix the status check constraint to include 'revision' and 'rejected'.
     */
    public function up(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->text('revision_note')->nullable()->after('description');
            $table->string('revision_file_path')->nullable()->after('revision_note');
            $table->string('revision_original_filename')->nullable()->after('revision_file_path');
            $table->timestamp('revision_uploaded_at')->nullable()->after('revision_original_filename');

            if (DB::getDriverName() !== 'pgsql') {
                $table->string('status')->default('pending')->change();
            }
        });

        // Fix PostgreSQL check constraint for status column
        if (DB::getDriverName() === 'pgsql') {
            $constraints = DB::select("
                SELECT con.conname
                FROM pg_constraint con
                INNER JOIN pg_class rel ON rel.oid = con.conrelid
                WHERE rel.relname = 'stages'
                  AND con.contype = 'c'
                  AND con.conname LIKE '%status%'
            ");

            foreach ($constraints as $constraint) {
                DB::statement('ALTER TABLE stages DROP CONSTRAINT IF EXISTS "'.$constraint->conname.'"');
            }

            DB::statement("
                ALTER TABLE stages
                ADD CONSTRAINT stages_status_check
                CHECK (status IN ('pending', 'in_progress', 'completed', 'revision', 'rejected'))
            ");
        }
    }

    public function down(): void
    {
        Schema::table('stages', function (Blueprint $table) {
            $table->dropColumn([
                'revision_note',
                'revision_file_path',
                'revision_original_filename',
                'revision_uploaded_at',
            ]);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE stages DROP CONSTRAINT IF EXISTS stages_status_check');

            DB::statement("
                ALTER TABLE stages
                ADD CONSTRAINT stages_status_check
                CHECK (status IN ('pending', 'in_progress', 'completed'))
            ");
        }
    }
};
