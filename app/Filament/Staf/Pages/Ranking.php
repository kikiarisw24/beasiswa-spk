<?php

namespace App\Filament\Staf\Pages;

use Filament\Pages\Page;
use App\Models\ProfileMatchingResult;
use App\Models\Participant;
use Illuminate\Support\Facades\DB;

class Ranking extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static string $view = 'filament.staf.pages.ranking';

    protected static ?string $navigationLabel = 'Ranking Beasiswa';

    protected static ?int $navigationSort = 5;

    protected static ?string $title = 'Ranking Penerima Beasiswa';

    public function getViewData(): array
    {
        $results = ProfileMatchingResult::with(['participant'])
            ->orderBy('rank')
            ->get()
            ->map(function ($result) {
                // Ambil IPK dari participant_criteria_scores
                $criteriaScore = DB::table('participant_criteria_scores')
                    ->join('participant_scholarships', 'participant_criteria_scores.participant_scholarship_id', '=', 'participant_scholarships.id')
                    ->where('participant_scholarships.participant_id', $result->participant_id)
                    ->select('participant_criteria_scores.ipk', 'participant_criteria_scores.penghasilan_orangtua', 'participant_criteria_scores.jumlah_tanggungan')
                    ->first();

                // Attach data ke participant object
                $result->participant->ipk_actual = $criteriaScore->ipk ?? 0;
                $result->participant->penghasilan_orangtua_actual = $criteriaScore->penghasilan_orangtua ?? 0;
                $result->participant->jumlah_tanggungan_actual = $criteriaScore->jumlah_tanggungan ?? 0;

                return $result;
            });

        $stats = [
            'total_calculated' => ProfileMatchingResult::count(),
            'total_verified' => Participant::where('status', 'verified')->count(),
            'highest_score' => ProfileMatchingResult::max('final_score'),
            'lowest_score' => ProfileMatchingResult::min('final_score'),
            'average_score' => ProfileMatchingResult::avg('final_score'),
            'median_score' => $this->getMedianScore(),
            'last_calculated' => ProfileMatchingResult::latest('calculated_at')->first()?->calculated_at,
        ];

        return [
            'results' => $results,
            'stats' => $stats,
        ];
    }

    protected function getMedianScore(): ?float
    {
        $scores = ProfileMatchingResult::pluck('final_score')->sort()->values();
        $count = $scores->count();

        if ($count === 0) return null;

        if ($count % 2 === 0) {
            return ($scores[$count / 2 - 1] + $scores[$count / 2]) / 2;
        }

        return $scores[floor($count / 2)];
    }
}
