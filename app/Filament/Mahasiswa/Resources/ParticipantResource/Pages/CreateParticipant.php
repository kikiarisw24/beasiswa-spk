<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateParticipant extends CreateRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl(
            'edit',
            ['record' => $this->record->id]
        );
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }

    public static function canCreate(): bool
    {
        return Auth::check()
            && Auth::user()->participant === null;
    }
}
