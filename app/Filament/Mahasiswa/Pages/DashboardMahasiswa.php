<?php

namespace App\Filament\Mahasiswa\Pages;

use App\Models\Criteria;
use App\Models\Participant;
use Filament\Pages\Page;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;

class DashboardMahasiswa extends Page
{
    protected static ?string $navigationLabel = 'DashboardMahasiswa';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.mahasiswa.pages.dashboardmahasiswa';

    public ?Participant $participant = null;

    public bool $hasProfile = false;
    public bool $hasScholarship = false;
    public bool $hasScores = false;

    public function mount(): void
    {
        /** @var Authenticatable|null $user */
        $user = Auth::guard('web')->user();

        if (! $user) {
            return;
        }

        $this->participant = Participant::query()
            ->where('user_id', $user->id)
            ->with([
                'participantScholarships',
                'participantScores',
            ])
            ->first();

        if (! $this->participant) {
            return;
        }

        $this->hasProfile = true;

        $this->hasScholarship =
            $this->participant->participantScholarships->isNotEmpty();

        $totalCriteria = Criteria::query()->count();

        $this->hasScores =
            $totalCriteria > 0 &&
            $this->participant->participantScores->count() === $totalCriteria;
    }
}
