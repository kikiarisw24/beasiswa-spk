<?php

namespace App\Filament\Admin\Pages;

use App\Models\Ranking;
use App\Models\Scholarship;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Exports\RankingExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;

class RankingBeasiswa extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Ranking Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static string $view = 'filament.admin.pages.ranking-beasiswa';

    public ?int $scholarshipId = null;

    public function mount(): void
    {
        $this->scholarshipId = request()->get('scholarship_id')
            ?? Scholarship::first()?->id;
    }

    protected function getTableQuery(): Builder
    {
        return Ranking::query()
            ->with(['participant', 'scholarship'])
            ->when(
                $this->scholarshipId,
                fn($q) => $q->where('scholarship_id', $this->scholarshipId)
            )
            ->orderBy('rank');
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rank')->label('Peringkat'),
                Tables\Columns\TextColumn::make('participant.nama_lengkap')->label('Nama'),
                Tables\Columns\TextColumn::make('participant.nim')->label('NIM'),
                Tables\Columns\TextColumn::make('final_score')->numeric(3)->label('Nilai Akhir'),
                Tables\Columns\TextColumn::make('status')
                    ->colors([
                        'success' => 'lulus',
                        'danger' => 'tidak_lulus',
                    ]),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(
                    fn() =>
                    Excel::download(
                        new RankingExport($this->scholarshipId),
                        'ranking-beasiswa.xlsx'
                    )
                ),
        ];
    }
}
