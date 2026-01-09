<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScoreResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateParticipantScholarship extends CreateRecord
{
    protected static string $resource = ParticipantScoreResource::class;


    protected function authorizeAccess(): void
    {
        $participant = auth::user()->participant;

        if (! $participant || ! $participant->isComplete()) {
            abort(403, 'Lengkapi data diri mahasiswa terlebih dahulu.');
        }
    }
}
