<?php

namespace App\Filament\Staf\Resources\ParticipantResource\Pages;

use App\Filament\Staf\Resources\ParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditParticipant extends EditRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Set verified info jika status berubah dari pending
        if ($data['status'] !== 'pending' && !$this->record->verified_at) {
            $data['verified_at'] = now();
            $data['verified_by'] = Auth::id();
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
