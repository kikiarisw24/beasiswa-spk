<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParticipantCriteriaScore extends Model
{
    protected $fillable = [
        'participant_scholarship_id',
        // Raw data
        'ipk',
        'semester_aktif',
        'prestasi_akademik',
        'penghasilan_orangtua',
        'jumlah_tanggungan',
        'status_rumah',
        'pekerjaan_orangtua',
        'kepemilikan_aset',
        'keaktifan_organisasi',
        'keikutsertaan_event',
        'prestasi_non_akademik',
        'kontribusi_sosial',
        'riwayat_beasiswa',
        'kelengkapan_dokumen',
        'jarak_tempat_tinggal',
        // File uploads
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
        // Nilai terkonversi
        'nilai_c1',
        'nilai_c2',
        'nilai_c3',
        'nilai_c4',
        'nilai_c5',
        'nilai_c6',
        'nilai_c7',
        'nilai_c8',
        'nilai_s1',
        'nilai_s2',
        'nilai_s3',
        'nilai_s4',
        'nilai_s5',
        'nilai_s6',
        'nilai_s7',
        'is_complete',
        'submitted_at',
    ];

    protected $casts = [
        'ipk' => 'decimal:2',
        'penghasilan_orangtua' => 'decimal:2',
        'jarak_tempat_tinggal' => 'decimal:2',
        'is_complete' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function participantScholarship(): BelongsTo
    {
        return $this->belongsTo(ParticipantScholarship::class);
    }

    /**
     * Check if all criteria are filled
     */
    public function isComplete(): bool
    {
        return filled($this->ipk) &&
            filled($this->semester_aktif) &&
            filled($this->prestasi_akademik) &&
            filled($this->penghasilan_orangtua) &&
            filled($this->jumlah_tanggungan) &&
            filled($this->status_rumah) &&
            filled($this->pekerjaan_orangtua) &&
            filled($this->kepemilikan_aset) &&
            filled($this->keaktifan_organisasi) &&
            filled($this->keikutsertaan_event) &&
            filled($this->prestasi_non_akademik) &&
            filled($this->kontribusi_sosial) &&
            filled($this->riwayat_beasiswa) &&
            filled($this->kelengkapan_dokumen) &&
            filled($this->jarak_tempat_tinggal);
    }

    /**
     * Calculate kelengkapan dokumen from uploaded files
     */
    public function calculateKelengkapanDokumen(): int
    {
        $documents = [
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
        ];

        $count = 0;
        foreach ($documents as $doc) {
            if (filled($this->$doc)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * Auto-convert raw values to score (1-5)
     */
    public function convertToScores(): void
    {
        // C1: IPK
        $this->nilai_c1 = $this->convertIPK($this->ipk);

        // C2: Semester Aktif
        $this->nilai_c2 = $this->convertSemester($this->semester_aktif);

        // C3: Prestasi Akademik (sudah skala 1-5)
        $this->nilai_c3 = $this->prestasi_akademik;

        // C4: Penghasilan Orangtua
        $this->nilai_c4 = $this->convertPenghasilan($this->penghasilan_orangtua);

        // C5: Jumlah Tanggungan
        $this->nilai_c5 = $this->convertTanggungan($this->jumlah_tanggungan);

        // C6-C8, S1-S5: Sudah skala 1-5
        $this->nilai_c6 = $this->status_rumah;
        $this->nilai_c7 = $this->pekerjaan_orangtua;
        $this->nilai_c8 = $this->kepemilikan_aset;
        $this->nilai_s1 = $this->keaktifan_organisasi;

        // S2: Keikutsertaan Event
        $this->nilai_s2 = $this->convertEvent($this->keikutsertaan_event);

        $this->nilai_s3 = $this->prestasi_non_akademik;
        $this->nilai_s4 = $this->kontribusi_sosial;
        $this->nilai_s5 = $this->riwayat_beasiswa;

        // S6: Kelengkapan Dokumen - Auto calculate from uploaded files
        $this->kelengkapan_dokumen = $this->calculateKelengkapanDokumen();
        $this->nilai_s6 = $this->convertDokumen($this->kelengkapan_dokumen);

        // S7: Jarak Tempat Tinggal
        $this->nilai_s7 = $this->convertJarak($this->jarak_tempat_tinggal);

        $this->save();
    }

    // Conversion methods
    private function convertIPK($ipk): int
    {
        if ($ipk >= 3.75) return 5;
        if ($ipk >= 3.50) return 4;
        if ($ipk >= 3.25) return 3;
        if ($ipk >= 3.00) return 2;
        return 1;
    }

    private function convertSemester($semester): int
    {
        if (in_array($semester, [4, 5])) return 5;
        if (in_array($semester, [3, 6])) return 4;
        if (in_array($semester, [2, 7])) return 3;
        if (in_array($semester, [1, 8])) return 2;
        return 1;
    }

    private function convertPenghasilan($penghasilan): int
    {
        if ($penghasilan < 1000000) return 5;
        if ($penghasilan <= 2000000) return 4;
        if ($penghasilan <= 3000000) return 3;
        if ($penghasilan <= 4000000) return 2;
        return 1;
    }

    private function convertTanggungan($tanggungan): int
    {
        if ($tanggungan >= 5) return 5;
        if ($tanggungan == 4) return 4;
        if ($tanggungan == 3) return 3;
        if ($tanggungan == 2) return 2;
        return 1;
    }

    private function convertEvent($event): int
    {
        if ($event > 10) return 5;
        if ($event >= 7) return 4;
        if ($event >= 4) return 3;
        if ($event >= 1) return 2;
        return 1;
    }

    private function convertDokumen($dokumen): int
    {
        $persentase = ($dokumen / 15) * 100;

        if ($persentase == 100) return 5;
        if ($persentase >= 80) return 4;
        if ($persentase >= 60) return 3;
        if ($persentase >= 40) return 2;
        return 1;
    }

    private function convertJarak($jarak): int
    {
        if ($jarak > 50) return 5;
        if ($jarak >= 20) return 4;
        if ($jarak >= 10) return 3;
        if ($jarak >= 5) return 2;
        return 1;
    }
}
