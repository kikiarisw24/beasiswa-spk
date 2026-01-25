<?php
// File: app/Filament/Admin/Resources/UserResource/Pages/ListUsers.php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use App\Filament\Admin\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah User')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua')
                ->badge(fn() => $this->getModel()::count()),

            'admin' => Tab::make('Admin')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('role', fn($q) => $q->where('name', 'admin'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('role', fn($q) => $q->where('name', 'admin'))->count()
                )
                ->badgeColor('danger'),

            'staf' => Tab::make('Staf')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('role', fn($q) => $q->where('name', 'staf'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('role', fn($q) => $q->where('name', 'staf'))->count()
                )
                ->badgeColor('warning'),

            'pimpinan' => Tab::make('Pimpinan')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('role', fn($q) => $q->where('name', 'pimpinan'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('role', fn($q) => $q->where('name', 'pimpinan'))->count()
                )
                ->badgeColor('success'),

            'mahasiswa' => Tab::make('Mahasiswa')
                ->modifyQueryUsing(
                    fn(Builder $query) =>
                    $query->whereHas('role', fn($q) => $q->where('name', 'mahasiswa'))
                )
                ->badge(
                    fn() =>
                    $this->getModel()::whereHas('role', fn($q) => $q->where('name', 'mahasiswa'))->count()
                )
                ->badgeColor('info'),
        ];
    }
}
