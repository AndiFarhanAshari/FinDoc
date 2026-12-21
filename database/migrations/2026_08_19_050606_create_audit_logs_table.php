<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained('submissions')->cascadeOnDelete();
            $table->string('action', 50); // 'status_changed', 'revision_requested', 'stage_updated', 'note_added', 'file_downloaded'
            $table->text('description');
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // Index for fast lookup per submission
        DB::statement('CREATE INDEX idx_audit_logs_submission_id ON audit_logs(submission_id)');
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
