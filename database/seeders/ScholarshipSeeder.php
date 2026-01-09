<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Scholarship;

class ScholarshipSeeder extends Seeder
{
    public function run(): void
    {
        Scholarship::create([
            'kode_beasiswa' => 'BSW-01',
            'nama_beasiswa' => 'Beasiswa Prestasi Akademik',
            'tahun' => 2025,
            'kuota' => 3,
            'status' => 'aktif',
        ]);
    }
}

