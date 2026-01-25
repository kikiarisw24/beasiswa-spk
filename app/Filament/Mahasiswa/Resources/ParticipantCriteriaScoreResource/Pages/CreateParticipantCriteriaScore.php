<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantCriteriaScoreResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use App\Models\ParticipantCriteriaScore;

class CreateParticipantCriteriaScore extends CreateRecord
{
    protected static string $resource = ParticipantCriteriaScoreResource::class;

    public function getTitle(): string
    {
        return 'Isi Persyaratan Beasiswa';
    }

    public function getHeading(): string
    {
        return 'Formulir Persyaratan Beasiswa';
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Data persyaratan berhasil disimpan!';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Validasi: cek apakah sudah pernah mengisi untuk beasiswa ini
        $exists = ParticipantCriteriaScore::where('participant_scholarship_id', $data['participant_scholarship_id'])
            ->exists();

        if ($exists) {
            Notification::make()
                ->title('Data Sudah Ada')
                ->body('Anda sudah mengisi persyaratan untuk beasiswa ini. Silakan edit data yang sudah ada.')
                ->warning()
                ->send();

            $this->halt();
        }

        // Set status complete jika semua field terisi
        $data['is_complete'] = $this->checkIfComplete($data);
        $data['submitted_at'] = $data['is_complete'] ? now() : null;

        return $data;
    }

    protected function afterCreate(): void
    {
        $record = $this->record;

        // Auto-calculate kelengkapan dokumen
        $record->kelengkapan_dokumen = $record->calculateKelengkapanDokumen();

        // Auto-convert nilai ke skala 1-5
        $record->convertToScores();

        Notification::make()
            ->title('Berhasil!')
            ->body('Data persyaratan telah disimpan. Kelengkapan dokumen: ' . $record->kelengkapan_dokumen . '/15')
            ->success()
            ->duration(5000)
            ->send();
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    private function checkIfComplete(array $data): bool
    {
        $requiredFields = [
            'ipk',
            'semester_aktif',
            'prestasi_akademik',
            'penghasilan_orangtua',
            'jumlah_tanggungan',
            'status_rumah',
            'pekerjaan_orangtua',
            'kepemilikan_aset',
            'keaktifan_organisasi',
            'keikutsertaan_event',
            'prestasi_non_akademik',
            'kontribusi_sosial',
            'riwayat_beasiswa',
            'kelengkapan_dokumen',
            'jarak_tempat_tinggal',
        ];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || $data[$field] === null || $data[$field] === '') {
                return false;
            }
        }

        return true;
    }
}
