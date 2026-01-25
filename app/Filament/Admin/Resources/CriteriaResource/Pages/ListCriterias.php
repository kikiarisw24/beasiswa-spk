<?php
// File: app/Filament/Admin/Resources/CriteriaResource/Pages/ListCriteria.php

namespace App\Filament\Admin\Resources\CriteriaResource\Pages;

use App\Filament\Admin\Resources\CriteriaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListCriteria extends ListRecords
{
    protected static string $resource = CriteriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Kriteria')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn() => $this->getModel()::count()),

            'cf' => Tab::make('Core Factor')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('factorType', fn($q) => $q->where('name', 'CF'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('factorType', fn($q) => $q->where('name', 'CF'))->count()
                )
                ->badgeColor('success'),

            'sf' => Tab::make('Secondary Factor')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('factorType', fn($q) => $q->where('name', 'SF'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('factorType', fn($q) => $q->where('name', 'SF'))->count()
                )
                ->badgeColor('warning'),
        ];
    }
}
