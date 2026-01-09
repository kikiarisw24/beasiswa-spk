<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $mahasiswaRole = Role::where('name', 'mahasiswa')->firstOrFail();

        // ADMIN
        User::firstOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // MAHASISWA
        foreach ([1, 2, 3] as $i) {
            User::firstOrCreate(
                ['email' => "mhs{$i}@demo.test"],
                [
                    'name' => "Mahasiswa {$i}",
                    'password' => Hash::make('password'),
                    'role_id' => $mahasiswaRole->id,
                ]
            );
        }
    }
}
