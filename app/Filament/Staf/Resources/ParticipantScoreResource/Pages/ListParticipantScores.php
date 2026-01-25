<?php

namespace App\Filament\Staf\Resources\ParticipantScoreResource\Pages;

use App\Filament\Staf\Resources\ParticipantScoreResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Criteria;

class ListParticipantScores extends ListRecords
{
    protected static string $resource = ParticipantScoreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Input Nilai Baru')
                ->icon('heroicon-o-plus'),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'all' => Tab::make('Semua')
                ->badge(fn() => $this->getModel()::count()),
        ];

        // Tambahkan tab per kriteria
        $criteria = Criteria::orderBy('name')->get();
        foreach ($criteria as $criterion) {
            $tabs[$criterion->code] = Tab::make($criterion->name)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('criteria_id', $criterion->id))
                ->badge(fn() => $this->getModel()::where('criteria_id', $criterion->id)->count());
        }

        return $tabs;
    }
}
