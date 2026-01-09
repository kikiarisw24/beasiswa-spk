<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use App\Models\ParticipantScholarship;

class CreateParticipantScholarship extends CreateRecord
{
    protected static string $resource = ParticipantScholarshipResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $participant = Auth::user()->participant;

        if (! $participant) {
            abort(403, 'Lengkapi data diri terlebih dahulu.');
        }

        $exists = ParticipantScholarship::where(
            'participant_id',
            $participant->id
        )->where(
            'scholarship_id',
            $data['scholarship_id']
        )->exists();

        if ($exists) {
            abort(422, 'Anda sudah mendaftar beasiswa ini.');
        }

        $data['participant_id'] = $participant->id;

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
