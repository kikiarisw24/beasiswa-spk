<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FactorType;

class FactorTypeSeeder extends Seeder
{
    public function run(): void
    {
        FactorType::insert([
            ['name' => 'CF', 'weight' => 0.60],
            ['name' => 'SF', 'weight' => 0.40],
        ]);
    }
}
