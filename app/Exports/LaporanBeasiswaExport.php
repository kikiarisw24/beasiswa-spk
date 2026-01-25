<?php

namespace App\Exports;

use App\Models\ProfileMatchingResult;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanBeasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    protected int $kuota = 3;

    public function collection()
    {
        return ProfileMatchingResult::with('participant')
            ->orderBy('rank')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Program Studi',
            'IPK',
            'Skor Akhir',
            'Peringkat',
            'Status Rekomendasi',
        ];
    }

    public function map($row): array
    {
        static $no = 1;

        return [
            $no++,
            $row->participant->nim,
            $row->participant->nama_lengkap,
            $row->participant->prodi,
            number_format($row->participant->ipk, 2),
            number_format($row->final_score, 2),
            $row->rank,
            $row->rank <= $this->kuota
                ? 'Direkomendasikan'
                : 'Tidak Direkomendasikan',
        ];
    }
}
