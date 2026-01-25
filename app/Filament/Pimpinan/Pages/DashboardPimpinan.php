<?php

namespace App\Filament\Pimpinan\Pages;

use Filament\Pages\Page;
use App\Models\Participant;
use App\Models\ProfileMatchingResult;
use App\Models\Scholarship;
use Illuminate\Support\Facades\DB;

class DashboardPimpinan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pimpinan.pages.dashboard-pimpinan';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Dashboard Pimpinan';

    public function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
            'topRanking' => $this->getTopRanking(),
            'statusDistribution' => $this->getStatusDistribution(),
            'prodiDistribution' => $this->getProdiDistribution(),
        ];
    }

    protected function getStats(): array
    {
        $totalPeserta = Participant::count();
        $verified = Participant::where('status', 'verified')->count();
        $pending = Participant::where('status', 'pending')->count();
        $rejected = Participant::where('status', 'rejected')->count();
        $calculated = ProfileMatchingResult::count();
        $avgFinalScore = ProfileMatchingResult::avg('final_score');

        return [
            'total_peserta' => $totalPeserta,
            'verified' => $verified,
            'pending' => $pending,
            'rejected' => $rejected,
            'calculated' => $calculated,
            'avg_final_score' => $avgFinalScore,
            'verification_rate' => $totalPeserta > 0 ? ($verified / $totalPeserta) * 100 : 0,
        ];
    }

    protected function getTopRanking(): array
    {
        return ProfileMatchingResult::with('participant')
            ->orderBy('rank')
            ->take(5)
            ->get()
            ->map(fn($result) => [
                'rank' => $result->rank,
                'nama' => $result->participant->nama_lengkap,
                'nim' => $result->participant->nim,
                'prodi' => $result->participant->prodi,
                'final_score' => $result->final_score,
            ])
            ->toArray();
    }

    protected function getStatusDistribution(): array
    {
        return [
            ['status' => 'Pending', 'count' => Participant::where('status', 'pending')->count()],
            ['status' => 'Verified', 'count' => Participant::where('status', 'verified')->count()],
            ['status' => 'Rejected', 'count' => Participant::where('status', 'rejected')->count()],
        ];
    }

    protected function getProdiDistribution(): array
    {
        return Participant::select('prodi', DB::raw('count(*) as total'))
            ->where('status', 'verified')
            ->groupBy('prodi')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get()
            ->map(fn($item) => [
                'prodi' => $item->prodi,
                'total' => $item->total,
            ])
            ->toArray();
    }
}
