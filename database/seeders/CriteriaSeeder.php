<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;
use App\Models\FactorType;
use Illuminate\Support\Facades\DB;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan FactorType sudah ada
        $cf = FactorType::where('name', 'CF')->first();
        $sf = FactorType::where('name', 'SF')->first();

        if (!$cf || !$sf) {
            $this->command->error('FactorType (CF/SF) belum ada! Jalankan FactorTypeSeeder dulu.');
            return;
        }

        $this->command->info('🔄 Menghapus kriteria lama...');

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Hapus data terkait
        DB::table('participant_scores')->truncate();
        DB::table('ideal_profiles')->truncate();

        // Hapus kriteria lama
        Criteria::truncate();

        // Enable foreign key checks kembali
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('✅ Kriteria lama berhasil dihapus');
        $this->command->info('📝 Membuat kriteria baru...');

        $criteria = [
            // CORE FACTOR (CF) - Bobot 60%
            [
                'code' => 'C1',
                'name' => 'IPK',
                'type' => 'benefit', // semakin tinggi semakin baik
                'factor_type_id' => $cf->id,
                'weight' => 50.00, // 50% dari CF (= 30% dari total)
                'target_value' => 3.50, // Fixed: 3.50 bukan 4.00
            ],
            [
                'code' => 'C2',
                'name' => 'Penghasilan Orang Tua',
                'type' => 'cost', // semakin rendah semakin baik
                'factor_type_id' => $cf->id,
                'weight' => 50.00, // 50% dari CF (= 30% dari total)
                'target_value' => 2000000, // Rp 2.000.000
            ],

            // SECONDARY FACTOR (SF) - Bobot 40%
            [
                'code' => 'C3',
                'name' => 'Jumlah Tanggungan',
                'type' => 'benefit', // semakin banyak semakin baik
                'factor_type_id' => $sf->id,
                'weight' => 50.00, // 50% dari SF (= 20% dari total)
                'target_value' => 3, // 3 orang
            ],
            [
                'code' => 'C4',
                'name' => 'Prestasi',
                'type' => 'benefit', // semakin tinggi semakin baik
                'factor_type_id' => $sf->id,
                'weight' => 50.00, // 50% dari SF (= 20% dari total)
                'target_value' => 3, // 3 = Nasional (1=Lokal, 2=Regional, 3=Nasional, 4=Internasional)
            ],
        ];

        foreach ($criteria as $criterion) {
            Criteria::create($criterion);
        }

        $this->command->info('✅ Kriteria baru berhasil dibuat!');
        $this->command->newLine();
        $this->command->table(
            ['Code', 'Name', 'Type', 'Factor', 'Weight (%)', 'Target'],
            Criteria::with('factorType')->get()->map(fn($c) => [
                $c->code,
                $c->name,
                $c->type,
                $c->factorType->name ?? '-',
                $c->weight,
                $c->target_value ?? '-',
            ])
        );

        $this->command->newLine();
        $this->command->info('📌 Penjelasan Bobot:');
        $this->command->line('- Core Factor (CF) = 60% dari total');
        $this->command->line('  * IPK = 50% dari CF = 30% dari total');
        $this->command->line('  * Penghasilan = 50% dari CF = 30% dari total');
        $this->command->line('- Secondary Factor (SF) = 40% dari total');
        $this->command->line('  * Tanggungan = 50% dari SF = 20% dari total');
        $this->command->line('  * Prestasi = 50% dari SF = 20% dari total');
        $this->command->newLine();
        $this->command->info('🎯 Target Value:');
        $this->command->line('- IPK: 3.50 (benefit - semakin tinggi semakin baik)');
        $this->command->line('- Penghasilan: Rp 2.000.000 (cost - semakin rendah semakin baik)');
        $this->command->line('- Tanggungan: 3 orang (benefit - semakin banyak semakin baik)');
        $this->command->line('- Prestasi: 3/Nasional (benefit - 1=Lokal, 2=Regional, 3=Nasional, 4=Internasional)');
    }
}
