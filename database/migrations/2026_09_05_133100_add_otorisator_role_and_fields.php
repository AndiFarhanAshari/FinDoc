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
        // 1. Modifikasi tabel users
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'position')) {
                $table->string('position', 50)->nullable()->after('role');
            }
        });

        if (DB::getDriverName() === 'pgsql') {
            $constraints = DB::select("
                SELECT con.conname
                FROM pg_constraint con
                INNER JOIN pg_class rel ON rel.oid = con.conrelid
                INNER JOIN pg_namespace nsp ON nsp.oid = rel.relnamespace
                WHERE rel.relname = 'users'
                  AND con.contype = 'c'
                  AND con.conname LIKE '%role%'
            ");

            foreach ($constraints as $constraint) {
                DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS "'.$constraint->conname.'"');
            }

            DB::statement("
                ALTER TABLE users
                ADD CONSTRAINT users_role_check
                CHECK (role IN ('user', 'admin', 'otorisator'))
            ");
        }

        // 2. Buat tabel signatures
        if (! Schema::hasTable('signatures')) {
            Schema::create('signatures', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('name', 100);
                $table->string('image_path', 255);
                $table->smallInteger('is_active')->default(0);
                $table->timestamps();

                $table->index(['user_id', 'is_active']);
            });
        }

        // 3. Buat tabel submission_signatures
        if (! Schema::hasTable('submission_signatures')) {
            Schema::create('submission_signatures', function (Blueprint $table) {
                $table->id();
                $table->foreignId('submission_id')->constrained('submissions')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('position', 50); // 'kaur' atau 'wadek2'
                $table->foreignId('signature_id')->nullable()->constrained('signatures')->nullOnDelete();
                $table->string('signature_image_path', 255);
                $table->timestamp('signed_at');
                $table->string('status', 20)->default('completed');
                $table->timestamps();

                $table->unique(['submission_id', 'position']);
            });
        }

        // 4. Tambah kolom pada tabel submissions
        Schema::table('submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('submissions', 'signing_turn')) {
                $table->string('signing_turn', 20)->nullable()->after('current_stage'); // 'kaur', 'wadek2', 'completed'
            }
            if (! Schema::hasColumn('submissions', 'otorisator_action')) {
                $table->string('otorisator_action', 20)->nullable()->after('signing_turn'); // 'revision', 'rejected'
            }
            if (! Schema::hasColumn('submissions', 'otorisator_action_by')) {
                $table->foreignId('otorisator_action_by')->nullable()->after('otorisator_action')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('submissions', 'otorisator_note')) {
                $table->text('otorisator_note')->nullable()->after('otorisator_action_by');
            }
            if (! Schema::hasColumn('submissions', 'otorisator_action_at')) {
                $table->timestamp('otorisator_action_at')->nullable()->after('otorisator_note');
            }
            if (! Schema::hasColumn('submissions', 'is_forwarded_to_user')) {
                $table->smallInteger('is_forwarded_to_user')->default(0)->after('otorisator_action_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (Schema::hasColumn('submissions', 'is_forwarded_to_user')) {
                $table->dropColumn('is_forwarded_to_user');
            }
            if (Schema::hasColumn('submissions', 'otorisator_action_at')) {
                $table->dropColumn('otorisator_action_at');
            }
            if (Schema::hasColumn('submissions', 'otorisator_note')) {
                $table->dropColumn('otorisator_note');
            }
            if (Schema::hasColumn('submissions', 'otorisator_action_by')) {
                $table->dropConstrainedForeignId('otorisator_action_by');
            }
            if (Schema::hasColumn('submissions', 'otorisator_action')) {
                $table->dropColumn('otorisator_action');
            }
            if (Schema::hasColumn('submissions', 'signing_turn')) {
                $table->dropColumn('signing_turn');
            }
        });

        Schema::dropIfExists('submission_signatures');
        Schema::dropIfExists('signatures');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'position')) {
                $table->dropColumn('position');
            }
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::statement("
                ALTER TABLE users
                ADD CONSTRAINT users_role_check
                CHECK (role IN ('user', 'admin'))
            ");
        }
    }
};
