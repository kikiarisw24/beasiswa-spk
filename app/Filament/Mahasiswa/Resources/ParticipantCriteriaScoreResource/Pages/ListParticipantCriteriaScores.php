<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParticipantCriteriaScores extends ListRecords
{
    protected static string $resource = ParticipantCriteriaScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Isi Persyaratan Baru')
                ->icon('heroicon-o-plus-circle'),
        ];
    }

    public function getTitle(): string
    {
        return 'Persyaratan Beasiswa';
    }

    public function getHeading(): string
    {
        return 'Persyaratan Beasiswa';
    }
}
