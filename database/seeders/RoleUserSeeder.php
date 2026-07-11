<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Universitas',
            'email' => 'admin@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Dr. Andi Pratama',
            'email' => 'andi@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0012345678',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Dr. Siti Rahmawati',
            'email' => 'siti@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'nidn' => '0012345679',
            'phone' => '081234567891',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241001',
            'phone' => '081234567892',
        ]);

        User::create([
            'name' => 'Ani Wijaya',
            'email' => 'ani@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241002',
            'phone' => '081234567893',
        ]);

        User::create([
            'name' => 'Citra Dewi',
            'email' => 'citra@e-learning.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'nim' => '20241003',
            'phone' => '081234567894',
        ]);
    }
}
