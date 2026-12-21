<?php

use App\Models\Agenda;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->foreignId('agenda_id')
                ->nullable()
                ->after('user_id')
                ->constrained('agendas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropForeignIdFor(Agenda::class);
            $table->dropColumn('agenda_id');
        });
    }
};
