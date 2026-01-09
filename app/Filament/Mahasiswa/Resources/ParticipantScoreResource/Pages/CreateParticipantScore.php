<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScoreResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScoreResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CreateParticipantScore extends CreateRecord
{
    protected static string $resource = ParticipantScoreResource::class;

    // ❌ Matikan tombol "Create & create another" (Filament v3)
    protected static bool $canCreateAnother = false;

    /**
     * Inject participant_id otomatis
     * dan kunci akses jika belum daftar beasiswa
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        $participant = $user?->participant;

        // ✅ Cek data diri
        if (! $participant) {
            Notification::make()
                ->title('Data diri belum lengkap')
                ->body('Silakan lengkapi data diri mahasiswa terlebih dahulu.')
                ->danger()
                ->send();

            $this->halt();
        }

        // ✅ Cek pendaftaran beasiswa
        if (! $participant->participantScholarships()->exists()) {
            Notification::make()
                ->title('Belum Daftar Beasiswa')
                ->body('Silakan daftar beasiswa sebelum mengisi nilai.')
                ->warning()
                ->send();

            $this->halt();
        }

        // ✅ Inject participant_id
        $data['participant_id'] = $participant->id;

        return $data;
    }
}
