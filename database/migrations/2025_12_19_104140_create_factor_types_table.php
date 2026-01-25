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
        Schema::create('factor_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // CF (Core Factor) / SF (Secondary Factor)
            $table->decimal('weight', 5, 2); // Bobot dalam persen (60.00 untuk CF, 40.00 untuk SF)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factor_types');
    }
};
