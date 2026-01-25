<?php

namespace App\Filament\Mahasiswa\Pages;

use Filament\Pages\Page;
use App\Models\ProfileMatchingResult;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardMahasiswa extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $title = 'Dashboard Mahasiswa';
    protected static string $view = 'filament.mahasiswa.pages.dashboard-mahasiswa';
    protected static ?int $navigationSort = 1;

    public ?float $finalScore = null;
    public ?int $ranking = null;
    public string $status = 'Belum Dinilai';

    public function mount(): void
    {
        $participant = Auth::user()->participant;

        if (!$participant) {
            return;
        }

        // Ambil hasil dari ProfileMatchingResult
        $result = ProfileMatchingResult::where('participant_id', $participant->id)->first();

        if (!$result) {
            return;
        }

        $this->finalScore = $result->final_score;
        $this->ranking = $result->rank;

        // Status lolos jika ranking <= 10 (sesuaikan dengan kuota beasiswa)
        $this->status = $result->rank <= 10 ? 'Lolos' : 'Tidak Lolos';
    }

    // TAMBAHKAN METHOD INI
    public function getViewData(): array
    {
        $user = Auth::user();
        $participant = $user->participant;

        if (!$participant) {
            return [
                'beasiswa_tersedia' => Scholarship::where('status', 'active')->count(),
                'beasiswa_diikuti' => 0,
                'kelengkapan_data_diri' => 0,
                'kelengkapan_persyaratan' => 0,
            ];
        }

        // Ambil data criteria score - CEK KOLOM is_complete LANGSUNG
        $criteriaScore = DB::table('participant_criteria_scores')
            ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
            ->where('participant_scholarships.participant_id', $participant->id)
            ->select('participant_criteria_scores.is_complete')
            ->first();

        // Hitung kelengkapan data diri
        $requiredFields = [
            'nama_lengkap',
            'nim',
            'prodi',
            'angkatan',
            'tempat_lahir',
            'tanggal_lahir',
            'no_hp',
            'alamat_lengkap',
        ];

        $filledFields = 0;
        foreach ($requiredFields as $field) {
            if (!empty($participant->$field)) {
                $filledFields++;
            }
        }

        $dataPersonPercentage = ($filledFields / count($requiredFields)) * 100;

        return [
            'beasiswa_tersedia' => Scholarship::where('status', 'active')->count(),
            'beasiswa_diikuti' => $participant->scholarships()->count(),
            'kelengkapan_data_diri' => round($dataPersonPercentage),
            'kelengkapan_persyaratan' => $criteriaScore && $criteriaScore->is_complete ? 100 : 0,
        ];
    }
}
