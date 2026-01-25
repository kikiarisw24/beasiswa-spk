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
        Schema::table('participant_criteria_scores', function (Blueprint $table) {
            // 1 participant_scholarship hanya boleh punya 1 criteria_scores
            $table->unique('participant_scholarship_id');
        });
    }

    public function down(): void
    {
        Schema::table('participant_criteria_scores', function (Blueprint $table) {
            $table->dropUnique(['participant_scholarship_id']);
        });
    }
};
