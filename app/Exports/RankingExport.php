<?php

namespace App\Exports;

use App\Models\Ranking;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RankingExport implements FromCollection, WithHeadings
{
    public function __construct(
        protected int $scholarshipId
    ) {}

    public function collection(): Collection
    {
        return Ranking::with('participant')
            ->where('scholarship_id', $this->scholarshipId)
            ->orderBy('rank')
            ->get()
            ->map(fn($r) => [
                'Nama'        => $r->participant->nama_lengkap,
                'NIM'         => $r->participant->nim,
                'Nilai Akhir' => $r->final_score,
                'Peringkat'   => $r->rank,
                'Status'      => strtoupper($r->status),
            ]);
    }

    public function headings(): array
    {
        return ['Nama', 'NIM', 'Nilai Akhir', 'Peringkat', 'Status'];
    }
}
