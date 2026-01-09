<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        $user = User::firstOrCreate([
            'name' => 'Admin Sistem',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);
    }
}
