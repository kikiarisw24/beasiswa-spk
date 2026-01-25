<?php

namespace App\Filament\Pimpinan\Pages;

use Filament\Pages\Page;
use App\Models\Participant;
use App\Models\ProfileMatchingResult;
use Illuminate\Support\Facades\DB;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use App\Exports\LaporanBeasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;



class LaporanBeasiswa extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?int $navigationSort = 3;
    protected static ?string $title = 'Laporan Beasiswa';

    protected static string $view = 'filament.pimpinan.pages.laporan-beasiswa';

    public function getViewData(): array
    {
        return [
            'summary'          => $this->getSummary(),
            'topPerformers'    => $this->getTopPerformers(),
            'finalResults'     => $this->getFinalResults(),
            'criteriaAnalysis' => $this->getCriteriaAnalysis(),
            'prodiAnalysis'    => $this->getProdiAnalysis(),
        ];
    }

    protected function getSummary(): array
    {
        return [
            'total_pendaftar'   => Participant::count(),
            'pending'           => Participant::where('status', 'pending')->count(),
            'verified'          => Participant::where('status', 'verified')->count(),
            'rejected'          => Participant::where('status', 'rejected')->count(),
            'calculated'        => ProfileMatchingResult::count(),
            'avg_ipk'           => Participant::where('status', 'verified')->avg('ipk'),
            'avg_final_score'   => ProfileMatchingResult::avg('final_score'),
        ];
    }

    protected function getTopPerformers(): array
    {
        return ProfileMatchingResult::with('participant')
            ->orderBy('rank')
            ->take(5)
            ->get()
            ->toArray();
    }

    /**
     * TABEL UTAMA REKAP HASIL SELEKSI (INTI KEPUTUSAN)
     */
    protected function getFinalResults(): array
    {
        $kuota = 3; // jumlah penerima beasiswa

        return ProfileMatchingResult::with('participant')
            ->orderBy('rank')
            ->get()
            ->map(function ($item) use ($kuota) {
                return [
                    'nim'         => $item->participant->nim,
                    'nama'        => $item->participant->nama_lengkap,
                    'prodi'       => $item->participant->prodi,
                    'ipk'         => $item->participant->ipk,
                    'final_score' => $item->final_score,
                    'rank'        => $item->rank,
                    'status'      => $item->rank <= $kuota
                        ? 'Direkomendasikan'
                        : 'Tidak Direkomendasikan',
                ];
            })
            ->toArray();
    }

    protected function getCriteriaAnalysis(): array
    {
        $verified = Participant::where('status', 'verified')->get();

        return [
            'avg_ipk'          => $verified->avg('ipk'),
            'max_ipk'          => $verified->max('ipk'),
            'min_ipk'          => $verified->min('ipk'),
            'avg_penghasilan'  => $verified->avg('penghasilan_orangtua'),
            'avg_tanggungan'   => $verified->avg('jumlah_tanggungan'),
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
                    $data = $this->getFinalResults();

                    return response()->streamDownload(
                        fn() => print(
                            Pdf::loadView('pdf.laporan-beasiswa', [
                                'data' => $data
                            ])->setPaper('A4', 'portrait')->output()
                        ),
                        'laporan-beasiswa.pdf'
                    );
                }),

            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(
                    fn() =>
                    Excel::download(
                        new LaporanBeasiswaExport,
                        'laporan-beasiswa.xlsx'
                    )
                ),

        ];
    }
}
