<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            if (!Schema::hasColumn('scholarships', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('nama_beasiswa');
            }

            if (!Schema::hasColumn('scholarships', 'tanggal_mulai')) {
                $table->datetime('tanggal_mulai')->nullable()->after('kuota');
            }

            if (!Schema::hasColumn('scholarships', 'tanggal_selesai')) {
                $table->datetime('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'tanggal_mulai', 'tanggal_selesai']);
        });
    }
};
