<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateParticipant extends CreateRecord
{
    protected static string $resource = ParticipantResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (Auth::user()->participant) {
            Notification::make()
                ->title('Data diri sudah ada')
                ->body('Anda hanya dapat memiliki satu data diri.')
                ->warning()
                ->send();

            $this->halt();
        }

        $data['user_id'] = Auth::id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('index');
    }
}
