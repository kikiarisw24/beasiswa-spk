<?php

namespace Database\Seeders;

use App\Models\Criteria;
use App\Models\IdealProfile;
use App\Models\Scholarship;
use Illuminate\Database\Seeder;

class IdealProfileSeeder extends Seeder
{
    public function run(): void
    {
        $scholarship = Scholarship::first();

        if (! $scholarship) {
            throw new \Exception('Scholarship not found. Run ScholarshipSeeder first.');
        }

        $ideals = [
            'C1' => 4.00, // IPK ideal
            'C2' => 3.00, // Penghasilan (lebih kecil lebih baik)
            'C3' => 4.00, // Prestasi
            'C4' => 3.00, // Organisasi
        ];

        foreach ($ideals as $code => $value) {
            $criteria = Criteria::where('code', $code)->first();

            if (! $criteria) {
                continue; // atau throw Exception
            }

            IdealProfile::create([
                'scholarship_id' => $scholarship->id,
                'criteria_id' => $criteria->id,
                'ideal_value' => $value,
            ]);
        }
    }
}
