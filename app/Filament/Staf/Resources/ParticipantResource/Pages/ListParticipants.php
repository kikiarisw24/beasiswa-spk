<?php

namespace App\Filament\Staf\Resources\ParticipantResource\Pages;

use App\Filament\Staf\Resources\ParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListParticipants extends ListRecords
{
    protected static string $resource = ParticipantResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn() => $this->getModel()::count()),

            'pending' => Tab::make('Pending')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->badge(fn() => $this->getModel()::where('status', 'pending')->count())
                ->badgeColor('warning'),

            'verified' => Tab::make('Verified')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'verified'))
                ->badge(fn() => $this->getModel()::where('status', 'verified')->count())
                ->badgeColor('success'),

            'rejected' => Tab::make('Rejected')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'rejected'))
                ->badge(fn() => $this->getModel()::where('status', 'rejected')->count())
                ->badgeColor('danger'),
        ];
    }
}
