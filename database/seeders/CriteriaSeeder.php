<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;
use App\Models\FactorType;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $cf = FactorType::where('name', 'CF')->first();
        $sf = FactorType::where('name', 'SF')->first();

        Criteria::insert([
            [
                'code' => 'C1',
                'name' => 'IPK',
                'type' => 'benefit',
                'weight' => 1.0,
                'factor_type_id' => $cf->id,
            ],
            [
                'code' => 'C2',
                'name' => 'Penghasilan Orang Tua',
                'type' => 'cost',
                'weight' => 1.0,
                'factor_type_id' => $cf->id,
            ],
            [
                'code' => 'C3',
                'name' => 'Prestasi',
                'type' => 'benefit',
                'weight' => 1.0,
                'factor_type_id' => $sf->id,
            ],
            [
                'code' => 'C4',
                'name' => 'Keaktifan Organisasi',
                'type' => 'benefit',
                'weight' => 1.0,
                'factor_type_id' => $sf->id,
            ],
        ]);
    }
}
