<?php

namespace App\Filament\Staf\Pages;

use Filament\Pages\Page;
use App\Models\Participant;
use App\Models\ParticipantScore;
use App\Models\Criteria;
use Illuminate\Support\Facades\DB;

class DashboardStaf extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.staf.pages.dashboard-staf';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Dashboard';

    public function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
            'recentParticipants' => $this->getRecentParticipants(),
            'criteriaProgress' => $this->getCriteriaProgress(),
        ];
    }

    protected function getStats(): array
    {
        $totalParticipants = Participant::count();
        $pendingCount = Participant::where('status', 'pending')->count();
        $verifiedCount = Participant::where('status', 'verified')->count();
        $rejectedCount = Participant::where('status', 'rejected')->count();

        return [
            [
                'label' => 'Total Peserta',
                'value' => $totalParticipants,
                'icon' => 'heroicon-o-users',
                'color' => 'primary',
                'description' => 'Total pendaftar',
            ],
            [
                'label' => 'Menunggu Verifikasi',
                'value' => $pendingCount,
                'icon' => 'heroicon-o-clock',
                'color' => 'warning',
                'description' => 'Perlu tindakan',
            ],
            [
                'label' => 'Terverifikasi',
                'value' => $verifiedCount,
                'icon' => 'heroicon-o-check-circle',
                'color' => 'success',
                'description' => number_format(($totalParticipants > 0 ? ($verifiedCount / $totalParticipants) * 100 : 0), 1) . '%',
            ],
            [
                'label' => 'Ditolak',
                'value' => $rejectedCount,
                'icon' => 'heroicon-o-x-circle',
                'color' => 'danger',
                'description' => number_format(($totalParticipants > 0 ? ($rejectedCount / $totalParticipants) * 100 : 0), 1) . '%',
            ],
        ];
    }

    protected function getRecentParticipants(): array
    {
        return Participant::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($participant) {
                // Ambil IPK dari participant_criteria_scores
                $criteriaScore = DB::table('participant_criteria_scores')
                    ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                    ->where('participant_scholarships.participant_id', $participant->id)
                    ->select('participant_criteria_scores.ipk')
                    ->first();

                return [
                    'id' => $participant->id,
                    'name' => $participant->nama_lengkap,
                    'nim' => $participant->nim,
                    'ipk' => $criteriaScore ? number_format((float)$criteriaScore->ipk, 2) : '0.00',
                    'status' => $participant->status,
                    'created_at' => $participant->created_at->diffForHumans(),
                ];
            })
            ->toArray();
    }

    protected function getCriteriaProgress(): array
    {
        $criteria = Criteria::all();
        $totalParticipants = Participant::where('status', 'verified')->count();

        return $criteria->map(function ($criterion) use ($totalParticipants) {
            $scoredCount = ParticipantScore::where('criteria_id', $criterion->id)
                ->distinct('participant_id')
                ->count('participant_id');

            $percentage = $totalParticipants > 0
                ? ($scoredCount / $totalParticipants) * 100
                : 0;

            return [
                'name' => $criterion->name,
                'completed' => $scoredCount,
                'total' => $totalParticipants,
                'percentage' => round($percentage, 1),
            ];
        })->toArray();
    }
}
