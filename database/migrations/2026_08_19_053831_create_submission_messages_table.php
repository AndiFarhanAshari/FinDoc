<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained('submissions')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender_type', 20); // 'user', 'ai', 'admin'
            $table->text('message');
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_escalated')->default(false);
            $table->timestamps();
        });

        DB::statement('CREATE INDEX idx_submission_messages_sub_id ON submission_messages(submission_id)');
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_messages');
    }
};
