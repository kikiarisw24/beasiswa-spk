<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditParticipantCriteriaScore extends EditRecord
{
    protected static string $resource = ParticipantCriteriaScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make()
                ->label('Lihat Detail'),
            Actions\DeleteAction::make()
                ->label('Hapus Data')
                ->requiresConfirmation()
                ->modalHeading('Hapus Data Persyaratan?')
                ->modalDescription('Data yang dihapus tidak dapat dikembalikan. Anda harus mengisi ulang dari awal.')
                ->successNotificationTitle('Data persyaratan berhasil dihapus'),
        ];
    }

    public function getTitle(): string
    {
        return 'Edit Persyaratan Beasiswa';
    }

    public function getHeading(): string
    {
        return 'Edit Formulir Persyaratan Beasiswa';
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Data persyaratan berhasil diperbarui!';
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // JANGAN OVERRIDE is_complete dan submitted_at saat edit
        // Biarkan tetap seperti sebelumnya
        return $data;
    }

    protected function afterSave(): void
    {
        $record = $this->record;

        // Auto-calculate kelengkapan dokumen
        if (method_exists($record, 'calculateKelengkapanDokumen')) {
            $record->kelengkapan_dokumen = $record->calculateKelengkapanDokumen();
        }

        // Auto-convert nilai ke skala 1-5
        if (method_exists($record, 'convertToScores')) {
            $record->convertToScores();
        }

        // PASTIKAN is_complete TETAP 1
        // Jangan ubah status complete yang sudah ada
        if ($record->isDirty(['is_complete', 'submitted_at'])) {
            $record->is_complete = 1;
            $record->submitted_at = $record->submitted_at ?? now();
            $record->saveQuietly(); // Save tanpa trigger event lagi
        }

        Notification::make()
            ->title('Berhasil!')
            ->body('Data persyaratan telah diperbarui.')
            ->success()
            ->duration(5000)
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
