<?php

namespace App\Filament\Staf\Resources\ParticipantScoreResource\Pages;

use App\Filament\Staf\Resources\ParticipantScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditParticipantScore extends EditRecord
{
    protected static string $resource = ParticipantScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn() => $this->getResource()::getUrl('index')),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Nilai berhasil diupdate')
            ->body('Perubahan nilai telah berhasil disimpan.');
    }
}
