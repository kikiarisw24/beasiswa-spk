<?php

namespace App\Filament\Mahasiswa\Widgets;

use App\Models\Scholarship;
use App\Models\ParticipantScholarship;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class BeasiswaStatsWidget extends BaseWidget
{
    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $participant = Auth::user()->participant;

        // Beasiswa yang aktif
        $activeScholarships = Scholarship::where(function ($query) {
            $query->where('status', 'active')
                ->orWhere('status', 1);
        })->count();

        // Beasiswa yang sudah didaftar mahasiswa ini
        $myScholarships = 0;
        if ($participant) {
            $myScholarships = ParticipantScholarship::where('participant_id', $participant->id)
                ->count();
        }

        // Status verifikasi
        $verificationStatus = 'Belum Lengkap';
        $verificationColor = 'warning';

        if ($participant) {
            if ($participant->isComplete()) {
                if (method_exists($participant, 'isVerified') && $participant->isVerified()) {
                    $verificationStatus = 'Terverifikasi';
                    $verificationColor = 'success';
                } elseif (method_exists($participant, 'isPending') && $participant->isPending()) {
                    $verificationStatus = 'Menunggu Verifikasi';
                    $verificationColor = 'info';
                } elseif (method_exists($participant, 'isRejected') && $participant->isRejected()) {
                    $verificationStatus = 'Ditolak';
                    $verificationColor = 'danger';
                } else {
                    $verificationStatus = 'Data Lengkap';
                    $verificationColor = 'success';
                }
            }
        }

        return [
            Stat::make('Beasiswa Aktif', $activeScholarships)
                ->description('Program beasiswa yang tersedia')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success'),

            Stat::make('Beasiswa Saya', $myScholarships)
                ->description('Beasiswa yang sudah didaftar')
                ->descriptionIcon('heroicon-o-clipboard-document-check')
                ->color('info'),

            Stat::make('Status Data', $verificationStatus)
                ->description($participant && !$participant->isComplete() ? 'Lengkapi data diri Anda' : 'Status data diri Anda')
                ->descriptionIcon('heroicon-o-shield-check')
                ->color($verificationColor),
        ];
    }
}
