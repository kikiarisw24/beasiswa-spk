<?php

namespace App\Filament\Pimpinan\Pages;

use Filament\Pages\Page;
use App\Models\Participant;
use App\Models\ProfileMatchingResult;
use App\Models\ParticipantScore;
use App\Models\Criteria;
use Illuminate\Support\Facades\DB;

class Monitoring extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';

    protected static string $view = 'filament.pimpinan.pages.monitoring';

    protected static ?string $navigationLabel = 'Monitoring';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Monitoring Progress Seleksi';

    public function getViewData(): array
    {
        return [
            'timeline' => $this->getTimeline(),
            'progressStats' => $this->getProgressStats(),
            'recentActivities' => $this->getRecentActivities(),
        ];
    }

    protected function getTimeline(): array
    {
        $totalParticipants = Participant::count();
        $verified = Participant::where('status', 'verified')->count();
        $calculated = ProfileMatchingResult::count();

        $verificationProgress = $totalParticipants > 0 ? ($verified / $totalParticipants) * 100 : 0;
        $calculationProgress = $verified > 0 ? ($calculated / $verified) * 100 : 0;

        return [
            [
                'step' => 'Pendaftaran',
                'count' => $totalParticipants,
                'status' => 'completed',
                'progress' => 100,
                'icon' => 'heroicon-o-user-plus',
            ],
            [
                'step' => 'Verifikasi',
                'count' => $verified,
                'total' => $totalParticipants,
                'status' => $verified === $totalParticipants ? 'completed' : 'in_progress',
                'progress' => $verificationProgress,
                'icon' => 'heroicon-o-check-badge',
            ],
            [
                'step' => 'Perhitungan',
                'count' => $calculated,
                'total' => $verified,
                'status' => $calculated === $verified && $verified > 0 ? 'completed' : ($calculated > 0 ? 'in_progress' : 'pending'),
                'progress' => $calculationProgress,
                'icon' => 'heroicon-o-calculator',
            ],
            [
                'step' => 'Ranking',
                'count' => ProfileMatchingResult::whereNotNull('rank')->count(),
                'status' => ProfileMatchingResult::count() > 0 ? 'completed' : 'pending',
                'progress' => ProfileMatchingResult::count() > 0 ? 100 : 0,
                'icon' => 'heroicon-o-trophy',
            ],
        ];
    }

    protected function getProgressStats(): array
    {
        $totalCriteria = Criteria::count();
        $totalVerified = Participant::where('status', 'verified')->count();
        $expectedScores = $totalCriteria * $totalVerified;
        $actualScores = ParticipantScore::count();

        return [
            'verification_rate' => Participant::count() > 0
                ? (Participant::where('status', 'verified')->count() / Participant::count()) * 100
                : 0,
            'scoring_progress' => $expectedScores > 0
                ? ($actualScores / $expectedScores) * 100
                : 0,
            'calculation_rate' => $totalVerified > 0
                ? (ProfileMatchingResult::count() / $totalVerified) * 100
                : 0,
        ];
    }

    protected function getRecentActivities(): array
    {
        $activities = [];

        // Recent verifications
        $recentVerifications = Participant::whereNotNull('verified_at')
            ->with('verifier')
            ->latest('verified_at')
            ->take(5)
            ->get();

        foreach ($recentVerifications as $participant) {
            $activities[] = [
                'type' => 'verification',
                'message' => "{$participant->nama_lengkap} telah diverifikasi",
                'user' => $participant->verifier?->name ?? 'System',
                'time' => $participant->verified_at,
                'status' => $participant->status,
            ];
        }

        // Recent calculations
        $recentCalculations = ProfileMatchingResult::with(['participant', 'calculator'])
            ->latest('calculated_at')
            ->take(5)
            ->get();

        foreach ($recentCalculations as $result) {
            $activities[] = [
                'type' => 'calculation',
                'message' => "Perhitungan untuk {$result->participant->nama_lengkap}",
                'user' => $result->calculator?->name ?? 'System',
                'time' => $result->calculated_at,
                'status' => 'completed',
            ];
        }

        // Sort by time
        usort($activities, fn($a, $b) => $b['time'] <=> $a['time']);

        return array_slice($activities, 0, 10);
    }
}
