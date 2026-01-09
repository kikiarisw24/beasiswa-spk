<?php

namespace App\Filament\Admin\Pages;

use App\Models\Criteria;
use App\Models\Participant;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Page
{
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static string $view = 'filament.admin.pages.dashboard';
    protected static ?int $navigationSort = 1;

    public ?Participant $participant = null;

    public bool $hasProfile = false;
    public bool $hasScholarship = false;
    public bool $hasScores = false;

    public function mount(): void
    {
        $user = Auth::user();

        $this->participant = Participant::where('user_id', $user->id)->first();

        if (! $this->participant) {
            return;
        }

        $this->hasProfile = true;

        $this->hasScholarship = $this->participant
            ->participantScholarships()
            ->exists();

        $this->hasScores =
            $this->participant->participantScores()->count() === Criteria::count();
    }
}
