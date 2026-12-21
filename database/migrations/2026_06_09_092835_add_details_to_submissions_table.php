<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('no_ktn')->nullable();
            $table->date('tanggal_ktn')->nullable();
            $table->decimal('nominal', 15, 2)->nullable();
        });

        // PostgreSQL requires a USING clause to alter the column type from ENUM to VARCHAR
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE submissions ALTER COLUMN status TYPE VARCHAR(255) USING status::text');
            DB::statement("ALTER TABLE submissions ALTER COLUMN status SET DEFAULT 'pending'");
        } else {
            Schema::table('submissions', function (Blueprint $table) {
                $table->string('status')->default('pending')->change();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['no_ktn', 'tanggal_ktn', 'nominal']);
        });

        // We don't restore the enum in PGSQL for simplicity/safety, as it's irreversible/tricky in some setups.
        // We can just keep it as varchar, or change type back to ENUM if needed.
    }
};
