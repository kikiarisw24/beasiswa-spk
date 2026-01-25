<?php

namespace App\Filament\Admin\Resources\ScholarshipResource\Pages;

use App\Filament\Admin\Resources\ScholarshipResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditScholarship extends EditRecord
{
    protected static string $resource = ScholarshipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn() => $this->getResource()::getUrl('index'))
                ->outlined(),

            Actions\ViewAction::make()
                ->label('Lihat')
                ->icon('heroicon-o-eye')
                ->color('info'),

            Actions\Action::make('toggle_status')
                ->label(fn() => $this->record->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan')
                ->icon(fn() => $this->record->status === 'aktif' ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                ->color(fn() => $this->record->status === 'aktif' ? 'warning' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn() => $this->record->status === 'aktif' ? 'Nonaktifkan Beasiswa' : 'Aktifkan Beasiswa')
                ->modalDescription(
                    fn() =>
                    $this->record->status === 'aktif'
                        ? 'Beasiswa ini akan dinonaktifkan dan tidak dapat dipilih oleh mahasiswa.'
                        : 'Beasiswa ini akan diaktifkan dan dapat dipilih oleh mahasiswa.'
                )
                ->action(function () {
                    $newStatus = $this->record->status === 'aktif' ? 'tidak_aktif' : 'aktif';
                    $this->record->update(['status' => $newStatus]);

                    Notification::make()
                        ->title('Status berhasil diubah!')
                        ->body("Beasiswa sekarang {$newStatus}")
                        ->success()
                        ->send();
                }),

            Actions\DeleteAction::make()
                ->label('Hapus')
                ->requiresConfirmation()
                ->modalHeading('Hapus Beasiswa')
                ->modalDescription('Apakah Anda yakin ingin menghapus beasiswa ini? Data yang sudah dihapus tidak dapat dikembalikan.')
                ->successNotificationTitle('Beasiswa berhasil dihapus'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Beasiswa berhasil diperbarui';
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Beasiswa berhasil diperbarui')
            ->body('Data beasiswa "' . $this->record->nama_beasiswa . '" telah diperbarui.')
            ->duration(5000);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Auto-update timestamp
        $data['updated_at'] = now();

        // Validasi tambahan jika perlu
        if (isset($data['kuota']) && $data['kuota'] < 1) {
            $data['kuota'] = 1;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        // Log activity atau kirim notifikasi jika perlu
        // activity()
        //     ->performedOn($this->record)
        //     ->causedBy(auth()->user())
        //     ->log('Beasiswa ' . $this->record->nama_beasiswa . ' telah diperbarui');
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label('Simpan Perubahan')
                ->icon('heroicon-o-check'),

            $this->getCancelFormAction()
                ->label('Batal')
                ->icon('heroicon-o-x-mark')
                ->color('gray'),
        ];
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }
}
