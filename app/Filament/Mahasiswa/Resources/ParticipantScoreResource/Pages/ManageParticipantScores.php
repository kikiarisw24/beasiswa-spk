<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScoreResource;
use App\Models\Participant;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;


class ManageParticipantScores extends ManageRecords
{
    protected static string $resource = ParticipantScoreResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['participant_id'] = Auth::user()->participant->id;

        return $data;
    }

    protected function canDelete($record): bool
    {
        return false;
    }
}
