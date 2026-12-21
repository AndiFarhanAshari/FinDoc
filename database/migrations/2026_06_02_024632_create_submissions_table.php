<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('document_type');
            $table->string('period');
            $table->text('notes')->nullable();
            $table->string('original_file_path');
            $table->string('result_file_path')->nullable();

            $table->enum('status', [
                'pending',
                'in_review',
                'completed',
            ])->default('pending');

            $table->string('current_stage')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
