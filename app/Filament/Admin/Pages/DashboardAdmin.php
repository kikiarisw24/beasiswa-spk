<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Scholarship;
use App\Models\Participant;
use App\Models\ProfileMatchingResult;
use App\Models\Criteria;
use Illuminate\Support\Facades\DB;

class DashboardAdmin extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Dashboard Admin';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.admin.pages.dashboard-admin';

    public function getViewData(): array
    {
        return [
            'stats' => $this->getStats(),
            'topRanking' => $this->getTopRanking(),
            'usersByRole' => $this->getUsersByRole(),
            'recentScholarships' => $this->getRecentScholarships(),
        ];
    }

    protected function getStats(): array
    {
        return [
            'total_users' => User::count(),
            'total_mahasiswa' => User::whereHas('role', fn($q) => $q->where('name', 'mahasiswa'))->count(),
            'total_staf' => User::whereHas('role', fn($q) => $q->where('name', 'staf'))->count(),
            'total_beasiswa' => Scholarship::count(),
            'total_participants' => Participant::count(),
            'verified_participants' => Participant::where('status', 'verified')->count(),
            'total_criteria' => Criteria::count(),
            'calculated_ranking' => ProfileMatchingResult::count(),
        ];
    }

    protected function getTopRanking(): array
    {
        return ProfileMatchingResult::with('participant')
            ->orderBy('rank', 'asc')
            ->take(5)
            ->get()
            ->map(function ($result) {
                // Ambil IPK dari participant_criteria_scores
                $criteriaScore = DB::table('participant_criteria_scores')
                    ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                    ->where('participant_scholarships.participant_id', $result->participant_id)
                    ->select('participant_criteria_scores.ipk')
                    ->first();

                return [
                    'rank' => $result->rank,
                    'nama' => $result->participant->nama_lengkap,
                    'nim' => $result->participant->nim,
                    'prodi' => $result->participant->prodi,
                    'ipk' => $criteriaScore ? number_format((float)$criteriaScore->ipk, 2) : '0.00',
                    'final_score' => number_format((float)$result->final_score, 2),
                    'cf_score' => number_format((float)$result->cf_score, 2),
                    'sf_score' => number_format((float)$result->sf_score, 2),
                ];
            })
            ->toArray();
    }

    protected function getUsersByRole(): array
    {
        return User::select('roles.name as role_name', DB::raw('count(*) as total'))
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->groupBy('roles.name')
            ->get()
            ->map(fn($item) => [
                'role' => ucfirst($item->role_name),
                'total' => $item->total,
            ])
            ->toArray();
    }

    protected function getRecentScholarships(): array
    {
        return Scholarship::latest()
            ->take(5)
            ->get()
            ->map(fn($scholarship) => [
                'id' => $scholarship->id,
                'kode' => $scholarship->kode_beasiswa,
                'nama' => $scholarship->nama_beasiswa,
                'kuota' => $scholarship->kuota,
                'tahun' => $scholarship->tahun,
                'status' => $scholarship->status,
                'pendaftar' => $scholarship->participants()->count(),
                'created_at' => $scholarship->created_at->format('d M Y'),
            ])
            ->toArray();
    }
}
