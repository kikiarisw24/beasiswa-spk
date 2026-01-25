<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    public function mount(): void
    {
        parent::mount();

        // Jika mahasiswa belum punya data diri → langsung ke form create
        if (Auth::user()->participant === null) {
            $this->redirect(
                ParticipantResource::getUrl('create')
            );
        }
    }
}
