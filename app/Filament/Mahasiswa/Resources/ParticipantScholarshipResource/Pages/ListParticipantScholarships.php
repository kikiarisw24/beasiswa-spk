<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParticipantScholarships extends ListRecords
{
    protected static string $resource = ParticipantScholarshipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Tidak ada actions untuk create manual
        ];
    }

    public function getTitle(): string
    {
        return 'Daftar Beasiswa Tersedia';
    }

    public function getHeading(): string
    {
        return 'Daftar Beasiswa Tersedia';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Bisa tambahkan widget stats jika perlu
        ];
    }
}
