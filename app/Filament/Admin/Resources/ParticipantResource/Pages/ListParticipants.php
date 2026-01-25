<?php

namespace App\Filament\Admin\Resources\ParticipantResource\Pages;

use App\Filament\Admin\Resources\ParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Peserta')
                ->icon('heroicon-o-plus-circle'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn() => \App\Models\Participant::count())
                ->badgeColor('primary'),

            'pending' => Tab::make('Menunggu Verifikasi')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->badge(fn() => \App\Models\Participant::where('status', 'pending')->count())
                ->badgeColor('warning'),

            'verified' => Tab::make('Terverifikasi')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'verified'))
                ->badge(fn() => \App\Models\Participant::where('status', 'verified')->count())
                ->badgeColor('success'),

            'rejected' => Tab::make('Ditolak')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'rejected'))
                ->badge(fn() => \App\Models\Participant::where('status', 'rejected')->count())
                ->badgeColor('danger'),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            // Bisa ditambahkan widget statistik di sini
        ];
    }
}
