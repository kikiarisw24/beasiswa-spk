<?php

namespace App\Filament\Pimpinan\Pages;

use Filament\Pages\Page;
use App\Models\ProfileMatchingResult;
use App\Models\Participant;
use App\Models\Scholarship;

class RankingBeasiswa extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static string $view = 'filament.pimpinan.pages.ranking-beasiswa';

    protected static ?string $navigationLabel = 'Ranking Beasiswa';

    protected static ?string $title = 'Ranking Beasiswa';

    protected static ?int $navigationSort = 2;

    public $selectedScholarship = null;

    public function mount()
    {
        // Set default scholarship jika ada
        $this->selectedScholarship = Scholarship::first()?->id;
    }

    public function getViewData(): array
    {
        return [
            'scholarships' => $this->getScholarships(),
            'rankings' => $this->getRankings(),
            'statistics' => $this->getStatistics(),
        ];
    }

    protected function getScholarships()
    {
        return Scholarship::orderBy('created_at', 'desc')->get();
    }

    protected function getRankings()
    {
        $query = ProfileMatchingResult::with(['participant'])
            ->orderBy('rank', 'asc');

        // Filter berdasarkan scholarship jika dipilih
        if ($this->selectedScholarship) {
            $query->whereHas('participant.scholarships', function ($q) {
                $q->where('scholarships.id', $this->selectedScholarship);
            });
        }

        return $query->get()->map(function ($result) {
            return [
                'rank' => $result->rank,
                'nim' => $result->participant->nim,
                'nama' => $result->participant->nama_lengkap,
                'prodi' => $result->participant->prodi,
                'ipk' => $result->participant->ipk ?? 0,
                'final_score' => round($result->final_score ?? 0, 4),
                'status' => $result->participant->status,
            ];
        })->toArray();
    }

    protected function getStatistics()
    {
        $rankings = $this->getRankings();

        return [
            'total_peserta' => count($rankings),
            'avg_score' => count($rankings) > 0 ? round(array_sum(array_column($rankings, 'final_score')) / count($rankings), 4) : 0,
            'highest_score' => count($rankings) > 0 ? max(array_column($rankings, 'final_score')) : 0,
            'lowest_score' => count($rankings) > 0 ? min(array_column($rankings, 'final_score')) : 0,
        ];
    }

    public function filterByScholarship($scholarshipId)
    {
        $this->selectedScholarship = $scholarshipId;
    }
}
