<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('current_stage');
            $table->decimal('total_processing_hours', 8, 2)->nullable()->after('completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['completed_at', 'total_processing_hours']);
        });
    }
};
