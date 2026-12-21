<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('file_type', ['word', 'excel', 'pdf', 'image']);
            $table->string('file_path');
            $table->string('original_filename');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_templates');
    }
};
