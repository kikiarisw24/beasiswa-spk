<?php

namespace App\Filament\Admin\Resources\ScholarshipResource\Pages;

use App\Exports\RankingExport;
use App\Filament\Admin\Resources\ScholarshipResource;
use App\Models\Ranking;
use App\Services\ProfileMatching\ProfileMatchingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class EditScholarship extends EditRecord
{
    protected static string $resource = ScholarshipResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('hitungRanking')
                ->label('Hitung Ranking')
                ->icon('heroicon-o-calculator')
                ->color('success')
                ->requiresConfirmation()
                ->action(function (ProfileMatchingService $service) {
                    $service->calculateAndStore($this->record->id);

                    Notification::make()
                        ->success()
                        ->title('Ranking berhasil dihitung')
                        ->send();
                }),

            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('danger')
                ->action(function () {

                    $rankings = Ranking::with('participant')
                        ->where('scholarship_id', $this->record->id)
                        ->orderBy('rank')
                        ->get();

                    if ($rankings->isEmpty()) {
                        Notification::make()
                            ->danger()
                            ->title('Ranking belum tersedia')
                            ->send();
                        return;
                    }

                    return response()->streamDownload(function () use ($rankings) {
                        echo Pdf::loadView('pdf.ranking', [
                            'rankings' => $rankings,
                            'scholarship' => $this->record,
                        ])->output();
                    }, 'ranking-' . Str::slug($this->record->name) . '.pdf');
                }),

            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(
                    fn() =>
                    Excel::download(
                        new RankingExport($this->record->id),
                        'ranking-' . Str::slug($this->record->name) . '.xlsx'
                    )
                ),
        ];
    }
}
