<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            if (!Schema::hasColumn('criteria', 'target_value')) {
                $table->integer('target_value')->after('weight');
            }
        });
    }

    public function down(): void
    {
        Schema::table('criteria', function (Blueprint $table) {
            if (Schema::hasColumn('criteria', 'target_value')) {
                $table->dropColumn('target_value');
            }
        });
    }
};
