<?php

namespace App\Filament\Mahasiswa\Pages;

use App\Exports\RankingSayaExport;
use App\Models\Criteria;
use App\Models\Participant;
use App\Models\Ranking;
use App\Models\Scholarship;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RankingSaya extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationLabel = 'Ranking Saya';
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static string $view = 'filament.mahasiswa.pages.ranking-saya';

    public ?int $scholarshipId = null;

    public ?Participant $participant = null;
    public int $filledScores = 0;
    public int $totalCriteria = 0;

    public function mount(): void
    {
        $this->participant = Participant::where('user_id', Auth::id())->first();

        if ($this->participant) {
            $this->filledScores = $this->participant->participantScores()->count();
            $this->totalCriteria = Criteria::count();
        }
    }

    protected function getTableQuery(): Builder
    {
        if (! $this->participant || $this->filledScores < $this->totalCriteria) {
            return Ranking::query()->whereRaw('1 = 0');
        }

        return Ranking::query()
            ->with('scholarship')
            ->where('participant_id', $this->participant->id)
            ->when(
                $this->scholarshipId,
                fn($q) =>
                $q->where('scholarship_id', $this->scholarshipId)
            );
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('scholarship.name')
                    ->label('Beasiswa'),

                Tables\Columns\TextColumn::make('final_score')
                    ->label('Skor Akhir')
                    ->numeric(3),

                Tables\Columns\TextColumn::make('rank')
                    ->label('Peringkat'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->getStateUsing(
                        fn($record) =>
                        $record->rank <= $record->scholarship->quota
                            ? 'Lulus'
                            : 'Tidak Lulus'
                    )
                    ->colors([
                        'success' => 'Lulus',
                        'danger' => 'Tidak Lulus',
                    ]),
            ])
            ->paginated(false);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->visible(
                    fn() =>
                    $this->participant &&
                        $this->filledScores === $this->totalCriteria &&
                        $this->scholarshipId
                )
                ->action(
                    fn() =>
                    Excel::download(
                        new RankingSayaExport(
                            $this->participant->id,
                            $this->scholarshipId
                        ),
                        'ranking-saya-' . Str::slug(
                            Scholarship::find($this->scholarshipId)->name
                        ) . '.xlsx'
                    )
                ),
        ];
    }

    protected function getViewData(): array
    {
        return [
            'participant' => $this->participant,
            'filledScores' => $this->filledScores,
            'totalCriteria' => $this->totalCriteria,
            'scholarships' => Scholarship::pluck('name', 'id'),
        ];
    }
}
