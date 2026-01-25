<?php

namespace App\Filament\Staf\Resources\ParticipantScoreResource\Pages;

use App\Filament\Staf\Resources\ParticipantScoreResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateParticipantScore extends CreateRecord
{
    protected static string $resource = ParticipantScoreResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Nilai berhasil diinput')
            ->body('Nilai peserta untuk kriteria telah berhasil disimpan.');
    }
}
