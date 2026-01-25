<?php

namespace App\Filament\Mahasiswa\Resources\ParticipantResource\Pages;

use App\Filament\Mahasiswa\Resources\ParticipantResource;
use App\Models\Participant;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ManageParticipants extends ManageRecords
{
    protected static string $resource = ParticipantResource::class;

    /**
     * Mahasiswa hanya boleh melihat data miliknya sendiri
     */
    protected function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    /**
     * Set user_id otomatis saat create
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }

    public static function canEdit($record): bool
    {
        return $record->user_id === Auth::id();
    }
}
