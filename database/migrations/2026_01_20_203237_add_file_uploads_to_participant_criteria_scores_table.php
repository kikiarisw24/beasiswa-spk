<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participant_criteria_scores', function (Blueprint $table) {
            // File bukti prestasi
            $table->string('file_prestasi_akademik')->nullable()->after('prestasi_akademik');
            $table->string('file_prestasi_non_akademik')->nullable()->after('prestasi_non_akademik');

            // 15 Dokumen kelengkapan
            $table->string('file_ktp_mahasiswa')->nullable()->after('kelengkapan_dokumen');
            $table->string('file_kartu_keluarga')->nullable();
            $table->string('file_sktm')->nullable();
            $table->string('file_slip_gaji')->nullable();
            $table->string('file_rekening_listrik')->nullable();
            $table->string('file_foto_rumah_depan')->nullable();
            $table->string('file_foto_rumah_dalam')->nullable();
            $table->string('file_ktp_orangtua')->nullable();
            $table->string('file_transkrip_nilai')->nullable();
            $table->string('file_sertifikat_prestasi')->nullable();
            $table->string('file_surat_aktif_kuliah')->nullable();
            $table->string('file_bukti_rumah')->nullable();
            $table->string('file_surat_kerja_orangtua')->nullable();
            $table->string('file_pas_foto')->nullable();
            $table->string('file_surat_pernyataan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('participant_criteria_scores', function (Blueprint $table) {
            $table->dropColumn([
                'file_prestasi_akademik',
                'file_prestasi_non_akademik',
                'file_ktp_mahasiswa',
                'file_kartu_keluarga',
                'file_sktm',
                'file_slip_gaji',
                'file_rekening_listrik',
                'file_foto_rumah_depan',
                'file_foto_rumah_dalam',
                'file_ktp_orangtua',
                'file_transkrip_nilai',
                'file_sertifikat_prestasi',
                'file_surat_aktif_kuliah',
                'file_bukti_rumah',
                'file_surat_kerja_orangtua',
                'file_pas_foto',
                'file_surat_pernyataan',
            ]);
        });
    }
};
