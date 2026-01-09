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
        Schema::table('criteria', function (Blueprint $table) {
            $table->decimal('weight', 4, 2)
                ->default(1)
                ->after('name');

            $table->foreignId('factor_type_id')
                ->constrained('factor_types')
                ->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            $table->dropForeign(['factor_type_id']);
            $table->dropColumn(['weight', 'factor_type_id']);
        });
    }
};
