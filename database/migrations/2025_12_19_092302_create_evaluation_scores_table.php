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
Schema::create('evaluation_scores', function (Blueprint $table) {
    $table->id();

    $table->foreignId('participant_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->foreignId('criteria_id')
          ->constrained('criteria')
          ->cascadeOnDelete();

    $table->decimal('value', 5, 2);

    $table->timestamps();

    $table->unique(['participant_id', 'criteria_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_scores');
    }
};
