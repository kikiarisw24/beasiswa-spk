<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;
use App\Models\User;

class ParticipantSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh peserta (dummy data)
        $participants = [
            [
                'nim' => '2021001',
                'nama' => 'Andi Pratama',
                'prodi' => 'Informatika',
                'angkatan' => 2021,
                'ipk' => 3.8,
            ],
            [
                'nim' => '2021002',
                'nama' => 'Budi Santoso',
                'prodi' => 'Sistem Informasi',
                'angkatan' => 2021,
                'ipk' => 3.6,
            ],
            [
                'nim' => '2021003',
                'nama' => 'Citra Dewi',
                'prodi' => 'Teknik Komputer',
                'angkatan' => 2021,
                'ipk' => 3.9,
            ],
        ];

        foreach ($participants as $p) {
            // Opsional: buat user login untuk peserta
            $user = User::create([
                'name' => $p['nama'],
                'email' => strtolower(str_replace(' ', '', $p['nama'])) . '@example.com',
                'password' => bcrypt('password'), // default password
                'role_id' => 3, // role peserta
            ]);

            Participant::create([
                'user_id' => $user->id,
                'nim' => $p['nim'],
                'nama' => $p['nama'],
                'prodi' => $p['prodi'],
                'angkatan' => $p['angkatan'],
                'ipk' => $p['ipk'],
            ]);
        }
    }
}
