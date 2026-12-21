<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // The base users migration already defines the role column.
    }

    public function down(): void
    {
        // Intentionally left blank to avoid dropping the base role column.
    }
};
