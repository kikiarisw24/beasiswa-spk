<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant_criteria_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_scholarship_id')
                ->constrained('participant_scholarships')
                ->cascadeOnDelete();

            // AKADEMIK (Core Factor - 25%)
            $table->decimal('ipk', 3, 2)->nullable()->comment('C1: IPK (12%)');
            $table->integer('semester_aktif')->nullable()->comment('C2: Semester Aktif (7%)');
            $table->integer('prestasi_akademik')->nullable()->comment('C3: Prestasi Akademik (6%) - Skala 1-5');

            // EKONOMI (Core Factor - 35%)
            $table->decimal('penghasilan_orangtua', 12, 2)->nullable()->comment('C4: Penghasilan Orangtua (12%)');
            $table->integer('jumlah_tanggungan')->nullable()->comment('C5: Jumlah Tanggungan (8%)');
            $table->integer('status_rumah')->nullable()->comment('C6: Status Kepemilikan Rumah (5%) - Skala 1-5');
            $table->integer('pekerjaan_orangtua')->nullable()->comment('C7: Pekerjaan Orangtua (5%) - Skala 1-5');
            $table->integer('kepemilikan_aset')->nullable()->comment('C8: Kepemilikan Aset (5%) - Skala 1-5');

            // AKTIVITAS (Secondary Factor - 22%)
            $table->integer('keaktifan_organisasi')->nullable()->comment('S1: Keaktifan Organisasi (8%) - Skala 1-5');
            $table->integer('keikutsertaan_event')->nullable()->comment('S2: Keikutsertaan Event (6%)');
            $table->integer('prestasi_non_akademik')->nullable()->comment('S3: Prestasi Non-Akademik (5%) - Skala 1-5');
            $table->integer('kontribusi_sosial')->nullable()->comment('S4: Kontribusi Sosial (3%) - Skala 1-5');

            // PENDUKUNG (Secondary Factor - 18%)
            $table->integer('riwayat_beasiswa')->nullable()->comment('S5: Riwayat Beasiswa (6%) - Skala 1-5');
            $table->integer('kelengkapan_dokumen')->nullable()->comment('S6: Kelengkapan Dokumen (6%)');
            $table->decimal('jarak_tempat_tinggal', 5, 2)->nullable()->comment('S7: Jarak Tempat Tinggal (6%) - dalam KM');

            // Nilai yang sudah dikonversi (1-5)
            $table->integer('nilai_c1')->nullable();
            $table->integer('nilai_c2')->nullable();
            $table->integer('nilai_c3')->nullable();
            $table->integer('nilai_c4')->nullable();
            $table->integer('nilai_c5')->nullable();
            $table->integer('nilai_c6')->nullable();
            $table->integer('nilai_c7')->nullable();
            $table->integer('nilai_c8')->nullable();
            $table->integer('nilai_s1')->nullable();
            $table->integer('nilai_s2')->nullable();
            $table->integer('nilai_s3')->nullable();
            $table->integer('nilai_s4')->nullable();
            $table->integer('nilai_s5')->nullable();
            $table->integer('nilai_s6')->nullable();
            $table->integer('nilai_s7')->nullable();

            // Status pengisian
            $table->boolean('is_complete')->default(false);
            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_criteria_scores');
    }
};
