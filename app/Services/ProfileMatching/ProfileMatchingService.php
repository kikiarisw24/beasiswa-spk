<?php

namespace App\Services\ProfileMatching;

use App\Models\IdealProfile;
use App\Models\Participant;
use App\Models\Ranking;
use Illuminate\Support\Facades\DB;

class ProfileMatchingService
{
    /**
     * Bobot GAP standar Profile Matching
     */
    protected array $gapWeights = [
        0 => 5,
        1 => 4.5,
        -1 => 4,
        2 => 3.5,
        -2 => 3,
        3 => 2.5,
        -3 => 2,
    ];

    /**
     * HITUNG RANKING (TANPA SIMPAN)
     */
    public function calculate(int $scholarshipId): array
    {
        $participants = Participant::with('participantScores.criteria.factorType')->get();

        $idealProfiles = IdealProfile::with('criteria.factorType')
            ->where('scholarship_id', $scholarshipId)
            ->get()
            ->keyBy('criteria_id');

        if ($participants->isEmpty() || $idealProfiles->isEmpty()) {
            return [];
        }

        $results = [];

        foreach ($participants as $participant) {

            $cfValues = [];
            $sfValues = [];

            foreach ($participant->participantScores as $score) {

                if (! isset($idealProfiles[$score->criteria_id])) {
                    continue;
                }

                $ideal = $idealProfiles[$score->criteria_id];
                $gap = $score->value - $ideal->ideal_value;

                $gapWeight = $this->gapWeights[$gap] ?? 1;

                if ($score->criteria->factorType->name === 'CF') {
                    $cfValues[] = $gapWeight * $score->criteria->weight;
                } else {
                    $sfValues[] = $gapWeight * $score->criteria->weight;
                }
            }

            $cfScore = count($cfValues) ? array_sum($cfValues) / count($cfValues) : 0;
            $sfScore = count($sfValues) ? array_sum($sfValues) / count($sfValues) : 0;

            $finalScore = ($cfScore * 0.6) + ($sfScore * 0.4);

            $results[] = [
                'participant_id' => $participant->id,
                'name' => $participant->nama_lengkap,
                'cf_score' => round($cfScore, 3),
                'sf_score' => round($sfScore, 3),
                'final_score' => round($finalScore, 3),
            ];
        }

        // ranking
        usort($results, fn($a, $b) => $b['final_score'] <=> $a['final_score']);

        foreach ($results as $i => &$row) {
            $row['rank'] = $i + 1;
        }

        return $results;
    }

    /**
     * HITUNG + SIMPAN KE TABEL rankings
     */
    public function calculateAndStore(int $scholarshipId): array
    {
        return DB::transaction(function () use ($scholarshipId) {

            $results = $this->calculate($scholarshipId);

            $quota = \App\Models\Scholarship::find($scholarshipId)?->quota ?? 0;

            Ranking::where('scholarship_id', $scholarshipId)->delete();

            foreach ($results as $row) {
                Ranking::create([
                    'scholarship_id' => $scholarshipId,
                    'participant_id' => $row['participant_id'],
                    'final_score' => $row['final_score'],
                    'rank' => $row['rank'],
                    'status' => $row['rank'] <= $quota ? 'lulus' : 'tidak_lulus',
                ]);
            }

            return $results;
        });
    }
}
