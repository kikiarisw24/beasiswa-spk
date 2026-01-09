<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantResource;
use App\Models\Participant;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Pages\EditRecord;
use Filament\Facades\Filament;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    public function mount(): void
    {
        parent::mount();

        $participant = Participant::where('user_id', auth::id())->first();

        if (! $participant) {
            // arahkan ke CREATE FORM (bukan insert otomatis)
            $this->redirect(
                ParticipantResource::getUrl('create')
            );

            return;
        }

        // jika sudah ada, langsung ke EDIT
        $this->redirect(
            ParticipantResource::getUrl('edit', [
                'record' => $participant,
            ])
        );
    }

    protected function getHeaderActions(): array
    {
        $user = Filament::auth()->user();

        if (! $user) {
            return [];
        }

        $user->loadMissing('participant');

        if ($user->participant) {
            return [];
        }

        return parent::getHeaderActions();
    }
}
