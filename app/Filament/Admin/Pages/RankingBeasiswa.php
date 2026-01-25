<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use App\Models\ProfileMatchingResult;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;


class RankingBeasiswa extends Page implements HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationLabel = 'Ranking Beasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static string $view = 'filament.admin.pages.ranking-beasiswa';
    protected static ?int $navigationSort = 3;

    protected function getTableQuery(): Builder
    {
        return ProfileMatchingResult::query()
            ->with(['participant' => function ($query) {
                $query->addSelect(['*']); // Load semua field
            }])
            ->orderBy('rank', 'asc');
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('rank')
                ->label('Ranking')
                ->badge()
                ->color(fn($state) => match (true) {
                    $state == 1 => 'success',
                    $state == 2 => 'warning',
                    $state == 3 => 'danger',
                    default => 'gray',
                })
                ->icon(fn($state) => match (true) {
                    $state == 1 => 'heroicon-o-trophy',
                    $state == 2 => 'heroicon-o-star',
                    $state == 3 => 'heroicon-o-star',
                    default => 'heroicon-o-hashtag',
                })
                ->sortable(),

            Tables\Columns\TextColumn::make('participant.nim')
                ->label('NIM')
                ->searchable()
                ->copyable(),

            Tables\Columns\TextColumn::make('participant.nama_lengkap')
                ->label('Nama Mahasiswa')
                ->searchable()
                ->weight('bold'),

            Tables\Columns\TextColumn::make('participant.prodi')
                ->label('Program Studi')
                ->searchable()
                ->wrap(),

            Tables\Columns\TextColumn::make('participant.ipk')
                ->label('IPK')
                ->badge()
                ->color('success')
                ->getStateUsing(function ($record) {
                    // Ambil IPK langsung dari database
                    $ps = DB::table('participant_scholarships')
                        ->where('participant_id', $record->participant_id)
                        ->first();

                    if (!$ps) return '0.00';

                    $cs = DB::table('participant_criteria_scores')
                        ->where('participant_scholarship_id', $ps->id)
                        ->first();

                    return $cs ? number_format($cs->ipk, 2) : '0.00';
                }),

            Tables\Columns\TextColumn::make('cf_score')
                ->label('CF Score')
                ->numeric(2) // ← UBAH DARI 4 KE 2
                ->toggleable(),

            Tables\Columns\TextColumn::make('sf_score')
                ->label('SF Score')
                ->numeric(2) // ← UBAH DARI 4 KE 2
                ->toggleable(),

            Tables\Columns\TextColumn::make('final_score')
                ->label('Skor Akhir')
                ->numeric(2) // ← UBAH DARI 4 KE 2
                ->sortable()
                ->weight('bold')
                ->color('primary'),

            Tables\Columns\TextColumn::make('calculated_at')
                ->label('Dihitung')
                ->dateTime('d M Y H:i')
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('participant.prodi')
                ->label('Program Studi')
                ->options(function () {
                    return \App\Models\Participant::query()
                        ->distinct()
                        ->pluck('prodi', 'prodi');
                })
                ->multiple(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view_detail')
                ->label('Detail')
                ->icon('heroicon-o-eye')
                ->url(
                    fn(ProfileMatchingResult $record): string =>
                    route('filament.staf.resources.participants.view', ['record' => $record->participant_id])
                )
                ->openUrlInNewTab(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns($this->getTableColumns())
            ->filters($this->getTableFilters())
            ->actions($this->getTableActions())
            ->defaultSort('rank', 'asc')
            ->striped()
            ->paginated([10, 25, 50, 'all']);
    }
}
