<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('participant_scores', function (Blueprint $table) {
            $table->decimal('final_score', 5, 2)
                ->default(0)
                ->after('participant_id');
        });
    }

    public function down(): void
    {
        Schema::table('participant_scores', function (Blueprint $table) {
            $table->dropColumn('final_score');
        });
    }
};
