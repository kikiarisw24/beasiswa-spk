<?php

namespace App\Filament\Staf\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use App\Services\ProfileMatchingService; // ← Pastikan ini tanpa \ProfileMatching
use App\Models\ProfileMatchingResult;
use App\Models\Participant;
use Filament\Actions\Action;

class ProfileMatching extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    protected static string $view = 'filament.staf.pages.profile-matching';
    protected static ?string $navigationLabel = 'Profile Matching';
    protected static ?int $navigationSort = 4;

    public $results;
    public $stats;

    public function mount(): void
    {
        $this->loadData();
    }

    protected function loadData(): void
    {
        $this->results = ProfileMatchingResult::with(['participant'])
            ->orderBy('rank')
            ->get();

        $this->stats = [
            'total_participants' => Participant::where('status', 'verified')->count(),
            'calculated' => ProfileMatchingResult::count(),
            'last_calculated' => ProfileMatchingResult::latest('calculated_at')->first()?->calculated_at,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('calculate')
                ->label('Jalankan Perhitungan')
                ->icon('heroicon-o-play')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Jalankan Profile Matching')
                ->modalDescription('Sistem akan menghitung ulang semua nilai peserta yang terverifikasi. Proses ini akan menimpa hasil perhitungan sebelumnya.')
                ->modalSubmitActionLabel('Ya, Jalankan')
                ->action(function () {
                    try {
                        $verifiedCount = Participant::where('status', 'verified')->count();

                        if ($verifiedCount === 0) {
                            Notification::make()
                                ->warning()
                                ->title('Tidak Ada Data')
                                ->body('Tidak ada peserta terverifikasi untuk dihitung.')
                                ->send();
                            return;
                        }

                        $service = new ProfileMatchingService();
                        $results = $service->calculateAll();

                        $this->loadData();

                        Notification::make()
                            ->success()
                            ->title('Perhitungan Berhasil')
                            ->body(count($results) . ' peserta berhasil dihitung.')
                            ->send();
                    } catch (\Exception $e) {
                        Notification::make()
                            ->danger()
                            ->title('Perhitungan Gagal')
                            ->body('Error: ' . $e->getMessage())
                            ->send();
                    }
                }),
        ];
    }
}
