<?php

namespace App\Filament\Pimpinan\Pages;

use Filament\Pages\Page;
use App\Models\Participant;
use App\Models\ProfileMatchingResult;
use App\Models\Criteria;
use Illuminate\Support\Facades\DB;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class LaporanBeasiswa extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pimpinan.pages.laporan-beasiswa';

    protected static ?string $navigationLabel = 'Laporan';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Laporan Beasiswa';

    public function getViewData(): array
    {
        return [
            'summary' => $this->getSummary(),
            'topPerformers' => $this->getTopPerformers(),
            'criteriaAnalysis' => $this->getCriteriaAnalysis(),
            'prodiAnalysis' => $this->getProdiAnalysis(),
        ];
    }

    protected function getSummary(): array
    {
        return [
            'total_pendaftar' => Participant::count(),
            'pending' => Participant::where('status', 'pending')->count(),
            'verified' => Participant::where('status', 'verified')->count(),
            'rejected' => Participant::where('status', 'rejected')->count(),
            'calculated' => ProfileMatchingResult::count(),
            'avg_ipk' => Participant::where('status', 'verified')->avg('ipk'),
            'avg_final_score' => ProfileMatchingResult::avg('final_score'),
        ];
    }

    protected function getTopPerformers(): array
    {
        return ProfileMatchingResult::with('participant')
            ->orderBy('rank')
            ->take(10)
            ->get()
            ->toArray();
    }

    protected function getCriteriaAnalysis(): array
    {
        $verified = Participant::where('status', 'verified')->get();

        return [
            'avg_ipk' => $verified->avg('ipk'),
            'max_ipk' => $verified->max('ipk'),
            'min_ipk' => $verified->min('ipk'),
            'avg_penghasilan' => $verified->avg('penghasilan_orangtua'),
            'avg_tanggungan' => $verified->avg('jumlah_tanggungan'),
        ];
    }

    protected function getProdiAnalysis(): array
    {
        return Participant::select('prodi', DB::raw('count(*) as total'))
            ->where('status', 'verified')
            ->groupBy('prodi')
            ->orderBy('total', 'desc')
            ->get()
            ->toArray();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    Notification::make()
                        ->warning()
                        ->title('Fitur Segera Hadir')
                        ->body('Export PDF akan tersedia segera.')
                        ->send();
                }),

            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    Notification::make()
                        ->warning()
                        ->title('Fitur Segera Hadir')
                        ->body('Export Excel akan tersedia segera.')
                        ->send();
                }),
        ];
    }
}
