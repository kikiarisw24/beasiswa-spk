<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rankings', function (Blueprint $table) {
            $table->enum('status', ['lulus', 'tidak_lulus'])
                ->default('tidak_lulus')
                ->after('rank');
        });
    }

    public function down(): void
    {
        Schema::table('rankings', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
