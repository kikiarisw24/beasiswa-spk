<?php

namespace App\Filament\Staf\Resources\ParticipantResource\Pages;

use App\Filament\Staf\Resources\ParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ViewParticipant extends ViewRecord
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label('Edit Status')
                ->icon('heroicon-o-pencil-square'),

            Actions\Action::make('verify')
                ->label('Verifikasi')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn($record) => $record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Verifikasi Peserta')
                ->modalDescription('Apakah Anda yakin ingin memverifikasi peserta ini?')
                ->action(function ($record) {
                    $record->update([
                        'status' => 'verified',
                        'verified_at' => now(),
                        'verified_by' => Auth::id(),
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Peserta Berhasil Diverifikasi')
                        ->body("Peserta {$record->nama_lengkap} telah diverifikasi.")
                        ->send();
                }),

            Actions\Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn($record) => $record->status === 'pending')
                ->requiresConfirmation()
                ->modalHeading('Tolak Peserta')
                ->modalDescription('Apakah Anda yakin ingin menolak peserta ini?')
                ->action(function ($record) {
                    $record->update([
                        'status' => 'rejected',
                        'verified_at' => now(),
                        'verified_by' => Auth::id(),
                    ]);

                    Notification::make()
                        ->success()
                        ->title('Peserta Berhasil Ditolak')
                        ->body("Peserta {$record->nama_lengkap} telah ditolak.")
                        ->send();
                }),

            Actions\Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn() => $this->getResource()::getUrl('index')),
        ];
    }
}
