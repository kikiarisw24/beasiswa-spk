<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Cek dulu apakah kolom sudah ada, kalau belum baru tambahkan
            if (!Schema::hasColumn('participants', 'ipk')) {
                $table->decimal('ipk', 3, 2)->default(0.00)->after('angkatan');
            }

            if (!Schema::hasColumn('participants', 'penghasilan_orangtua')) {
                $table->integer('penghasilan_orangtua')->nullable()->after('ipk');
            }

            if (!Schema::hasColumn('participants', 'jumlah_tanggungan')) {
                $table->unsignedTinyInteger('jumlah_tanggungan')->nullable()->after('penghasilan_orangtua');
            }

            if (!Schema::hasColumn('participants', 'prestasi')) {
                $table->string('prestasi', 20)->nullable()->after('jumlah_tanggungan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['ipk', 'penghasilan_orangtua', 'jumlah_tanggungan', 'prestasi']);
        });
    }
};
