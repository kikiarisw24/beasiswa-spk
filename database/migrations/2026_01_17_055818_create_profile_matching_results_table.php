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
        Schema::create('profile_matching_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // Core Factor Score (NCF)
            $table->decimal('cf_score', 8, 4)->nullable();

            // Secondary Factor Score (NSF)
            $table->decimal('sf_score', 8, 4)->nullable();

            // Final Score = (CF_weight * NCF) + (SF_weight * NSF)
            $table->decimal('final_score', 8, 4)->nullable();

            // Ranking
            $table->unsignedInteger('rank')->nullable();

            // Metadata
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('calculated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_matching_results');
    }
};
