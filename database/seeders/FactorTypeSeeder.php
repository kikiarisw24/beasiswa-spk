<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FactorType;

class FactorTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $factorTypes = [
            [
                'name' => 'CF', // Core Factor
                'weight' => 60.00,
            ],
            [
                'name' => 'SF', // Secondary Factor
                'weight' => 40.00,
            ],
        ];

        foreach ($factorTypes as $type) {
            FactorType::firstOrCreate(
                ['name' => $type['name']],
                ['weight' => $type['weight']]
            );
        }
    }
}
