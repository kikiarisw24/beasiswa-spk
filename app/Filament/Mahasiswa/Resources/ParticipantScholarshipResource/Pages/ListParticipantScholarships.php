<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantScholarshipResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListParticipantScholarships extends ListRecords
{
    protected static string $resource = ParticipantScholarshipResource::class;

    public function mount(): void
    {
        if (! Auth::user()->participant) {
            abort(403, 'Lengkapi data diri terlebih dahulu.');
        }
    }
}
