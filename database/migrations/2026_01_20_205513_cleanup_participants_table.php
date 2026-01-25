<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // HAPUS field yang sudah pindah ke participant_criteria_scores
            $table->dropColumn([
                'ipk',
                'penghasilan_orangtua',
                'jumlah_tanggungan',
                'prestasi',
            ]);

            // TAMBAH field data diri lengkap
            $table->string('tempat_lahir')->nullable()->after('nama_lengkap');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('tanggal_lahir');
            $table->string('agama')->nullable()->after('jenis_kelamin');
            $table->string('no_hp', 15)->nullable()->after('agama');
            $table->text('alamat_lengkap')->nullable()->after('no_hp');
            $table->string('kota', 100)->nullable()->after('alamat_lengkap');
            $table->string('provinsi', 100)->nullable()->after('kota');
            $table->string('kode_pos', 10)->nullable()->after('provinsi');

            // Field foto profil (optional)
            $table->string('foto_profil')->nullable()->after('kode_pos');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Kembalikan field lama
            $table->decimal('ipk', 3, 2)->nullable();
            $table->decimal('penghasilan_orangtua', 12, 2)->nullable();
            $table->integer('jumlah_tanggungan')->nullable();
            $table->string('prestasi')->nullable();

            // Hapus field baru
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'no_hp',
                'alamat_lengkap',
                'kota',
                'provinsi',
                'kode_pos',
                'foto_profil',
            ]);
        });
    }
};
