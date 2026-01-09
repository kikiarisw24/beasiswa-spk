<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;
use App\Models\Criteria;
use App\Models\EvaluationScore;

class EvaluationScoreSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = Criteria::all()->keyBy('code');

        foreach (Participant::all() as $participant) {

            // IPK langsung dari data participant
            EvaluationScore::create([
                'participant_id' => $participant->id,
                'criteria_id' => $criteria['C1']->id,
                'value' => $participant->ipk,
            ]);

            // Penghasilan Orang Tua (1 = sangat rendah, 5 = sangat tinggi)
            EvaluationScore::create([
                'participant_id' => $participant->id,
                'criteria_id' => $criteria['C2']->id,
                'value' => rand(2, 4),
            ]);

            // Prestasi
            EvaluationScore::create([
                'participant_id' => $participant->id,
                'criteria_id' => $criteria['C3']->id,
                'value' => rand(2, 5),
            ]);

            // Keaktifan Organisasi
            EvaluationScore::create([
                'participant_id' => $participant->id,
                'criteria_id' => $criteria['C4']->id,
                'value' => rand(2, 4),
            ]);
        }
    }
}
