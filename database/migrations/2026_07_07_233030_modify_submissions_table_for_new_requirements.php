<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Modify submissions table for the new no-file-upload flow:
     * - Make original_file_path nullable (no file upload required)
     * - Add revision_reason column for admin revision notes
     * - Add 'revision' to the allowed status values on PostgreSQL
     * - Drop result_file_path as it is no longer needed
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('original_file_path')->nullable()->change();
            $table->text('revision_reason')->nullable()->after('rejection_reason');
        });

        // Update PostgreSQL check constraint to include 'revision'
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE submissions DROP CONSTRAINT IF EXISTS submissions_status_check');
            DB::statement("
                ALTER TABLE submissions
                ADD CONSTRAINT submissions_status_check
                CHECK (status IN ('pending', 'in_review', 'completed', 'rejected', 'revision'))
            ");
        }
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('original_file_path')->nullable(false)->change();
            $table->dropColumn('revision_reason');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE submissions DROP CONSTRAINT IF EXISTS submissions_status_check');
            DB::statement("
                ALTER TABLE submissions
                ADD CONSTRAINT submissions_status_check
                CHECK (status IN ('pending', 'in_review', 'completed', 'rejected'))
            ");
        }
    }
};
